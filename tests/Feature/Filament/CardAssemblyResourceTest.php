<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CardAssemblies\Pages\CreateCardAssembly;
use App\Filament\Resources\CardAssemblies\Pages\EditCardAssembly;
use App\Filament\Resources\CardAssemblies\RelationManagers\MembersRelationManager;
use App\Filament\Resources\CardPrintings\Pages\EditCardPrinting;
use App\Models\CardAssembly;
use App\Models\User;
use App\Support\Localization\AdminPanels;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Livewire\Livewire;
use Tests\Concerns\BuildsCards;
use Tests\TestCase;

class CardAssemblyResourceTest extends TestCase
{
    use BuildsCards, DatabaseMigrations;

    public function test_admin_creates_functional_assembly_and_panorama(): void
    {
        Filament::setCurrentPanel(Filament::getPanel(AdminPanels::id('fr')));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $result = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($result->game)));
        $source = [['url' => 'https://example.test/assembly', 'kind' => 'publisher', 'organization' => 'Studio', 'accessed_on' => '2026-08-01']];
        foreach (['functional', 'panorama'] as $type) {
            Livewire::test(CreateCardAssembly::class)->fillForm([
                'game_id' => $result->game_id, 'name' => $type, 'key' => $type, 'type' => $type,
                'profile' => 'v_union', 'result_card_id' => $type === 'functional' ? $result->id : null, 'sources' => $source,
            ])->call('create')->assertHasNoFormErrors();
        }
        $assembly = CardAssembly::query()->where('type', 'functional')->sole();
        $panorama = CardAssembly::query()->where('type', 'panorama')->sole();
        foreach (['top-left', 'top-right', 'bottom-left', 'bottom-right'] as $slot) {
            $printing = $this->printing($result, $edition, $slot);
            $placement = $printing->placements()->sole();
            $placement->update(['fragment_key' => $slot]);
            foreach ([$assembly, $panorama] as $owner) {
                Livewire::test(MembersRelationManager::class, ['ownerRecord' => $owner, 'pageClass' => EditCardAssembly::class])
                    ->callTableAction(CreateAction::class, data: [
                        'slot' => $slot, 'printing_id' => $printing->id, 'placement_id' => $owner->is($assembly) ? $placement->id : null,
                    ])->assertHasNoActionErrors();
            }
        }
        foreach ([$assembly, $panorama] as $owner) {
            Livewire::test(EditCardAssembly::class, ['record' => $owner->id])->callAction('publish')->assertHasNoActionErrors();
        }
        $this->assertTrue($assembly->fresh()->is_visible);
        $this->assertSame(4, $assembly->members()->count());
        $this->assertSame(['bottom-left', 'bottom-right', 'top-left', 'top-right'], $assembly->members()->orderBy('slot')->pluck('slot')->all());
        $this->assertSame($result->id, $assembly->fresh()->result_card_id);
        $this->assertTrue($panorama->fresh()->is_visible);
        $this->assertSame(0, $assembly->images()->count());
        Livewire::test(EditCardAssembly::class, ['record' => $panorama->id])->callAction('hide')->assertHasNoActionErrors();
        $this->assertFalse($panorama->fresh()->is_visible);
        Livewire::test(EditCardPrinting::class, ['record' => $printing->id])->callAction('delete');
        $this->assertModelExists($printing);
    }
}

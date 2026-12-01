<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CardAssemblies\Pages\CreateCardAssembly;
use App\Filament\Resources\CardAssemblies\Pages\EditCardAssembly;
use App\Filament\Resources\CardAssemblies\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\CardAssemblies\RelationManagers\MembersRelationManager;
use App\Filament\Resources\CardPrintings\Pages\EditCardPrinting;
use App\Filament\Resources\CardPrintings\RelationManagers\ImagesRelationManager as PrintingImagesRelationManager;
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

    public function test_assembly_positions_and_empty_states_use_the_panel_language(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $card = $this->cardDefinition();
        $edition = $this->edition($this->expansion($this->catalog($card->game)));
        $printing = $this->printing($card, $edition);
        $preset = $card->game->cardAssemblies()->create(['key' => 'preset', 'name' => 'Preset', 'type' => 'panorama', 'profile' => 'v_union']);
        $custom = $card->game->cardAssemblies()->create([
            'key' => 'custom', 'name' => 'Custom', 'type' => 'panorama', 'profile' => 'custom', 'custom_slots' => ['top-left', 'right'],
            'sources' => [['url' => 'https://example.test/assembly', 'kind' => 'observation', 'organization' => 'Archive', 'accessed_on' => '2026-08-01']],
        ]);
        $preset->members()->create(['slot' => 'top-left', 'printing_id' => $printing->id]);
        $members = ['ownerRecord' => $custom, 'pageClass' => EditCardAssembly::class];

        foreach ([
            'fr' => ['En haut à gauche', 'Ajoutez un membre pour commencer.', 'Ajoutez un visuel pour commencer.'],
            'en' => ['Top left', 'Add a member to get started.', 'Add an image to get started.'],
        ] as $locale => [$slot, $emptyMembers, $emptyImages]) {
            app()->setLocale($locale);
            Filament::setCurrentPanel(Filament::getPanel(AdminPanels::id($locale)));
            Livewire::test(MembersRelationManager::class, ['ownerRecord' => $preset, 'pageClass' => EditCardAssembly::class])->assertSee($slot);
            Livewire::test(MembersRelationManager::class, $members)->assertSee($emptyMembers);
            Livewire::test(ImagesRelationManager::class, $members)->assertSee($emptyImages);
            Livewire::test(PrintingImagesRelationManager::class, ['ownerRecord' => $printing, 'pageClass' => EditCardPrinting::class])->assertSee($emptyImages);
        }

        $custom->members()->create(['slot' => 'top-left', 'printing_id' => $printing->id]);
        Livewire::test(MembersRelationManager::class, $members)->assertSee('top-left')->assertDontSee('Top left');
    }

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

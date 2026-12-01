<?php

namespace Tests\Feature\Cards;

use App\Models\CardPrinting;
use App\Models\Game;
use Database\Seeders\ContentLanguagesSeeder;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class PublicCardAssemblyConcurrencyTest extends TestCase
{
    use BuildsCards, UsesIsolatedSchema;

    public function test_card_responses_keep_one_catalogue_revision_across_commits(): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();
        config(['game-images.disk' => 'public']);
        Storage::fake('public');
        $game = Game::factory()->create(['slug' => 'pokemon']);
        $card = $this->cardDefinition(game: $game);
        $card->update(['is_visible' => true]);
        $edition = $this->edition($this->expansion($this->catalog($game)));
        $printing = $this->printing($card, $edition);
        $entry = $printing->catalogEntries()->sole();
        $entry->update(['is_visible' => true]);
        $printing->update(['is_visible' => true]);
        $distribution = $entry->distributions()->create(['product' => 'Revision 0']);
        $image = $this->saveCatalog($printing->images()->make(), [
            'image' => UploadedFile::fake()->image('catalogue.png', 24, 16), 'alt_text' => ['en' => 'Revision 0'],
        ]);
        config(['database.connections.catalogue_revision' => config('database.connections.pgsql')]);
        $editor = DB::connection('catalogue_revision');
        $this->beforeApplicationDestroyed(fn () => DB::purge('catalogue_revision'));
        $this->assertSame('gamestackr_testing', $editor->scalar('SELECT current_database()'));
        $this->assertSame($this->isolatedSchema, $editor->scalar('SELECT current_schema()'));
        $edit = null;
        DB::listen(static function (QueryExecuted $query) use (&$edit): void {
            if ($edit !== null && $query->connectionName === 'pgsql' && str_starts_with($query->sql, 'select * from "card_printings"')) {
                $write = $edit;
                $edit = null;
                $write();
            }
        });

        $detail = '/en/pokemon/cards/printings/standard';
        $list = '/en/pokemon/international/base-set';
        foreach ([[$detail, null], [$list, null], [$detail, 'REPEATABLE READ'], [$detail, 'READ COMMITTED']] as $revision => [$url, $isolation]) {
            $edit = fn () => $editor->transaction(function () use ($editor, $image, $distribution, $revision): void {
                $label = 'Revision '.($revision + 1);
                $editor->table('card_images')->where('id', $image->id)->update(['alt_text' => json_encode(['en' => $label])]);
                $editor->table('card_distributions')->where('id', $distribution->id)->update(['product' => $label]);
            });
            if ($isolation !== null) {
                DB::beginTransaction();
                DB::statement('SET TRANSACTION ISOLATION LEVEL '.$isolation);
            }
            try {
                $response = $this->get($url);
                $this->assertNull($edit, 'The editor committed during the public read.');
                if ($isolation === 'READ COMMITTED') {
                    $response->assertServiceUnavailable()->assertDontSee('Revision '.($revision + 1));
                } elseif ($url === $list) {
                    $response->assertOk()->assertInertia(fn (Assert $page) => $page->where('expansion.cards.data.0.image.alt', 'Revision '.$revision));
                } else {
                    $response->assertOk()->assertInertia(fn (Assert $page) => $page
                        ->where('card.image.alt', 'Revision '.$revision)
                        ->where('card.catalogEntries.0.distributions.0.product', 'Revision '.$revision));
                }
            } finally {
                if ($isolation !== null) {
                    DB::rollBack();
                }
            }
        }
        DB::transaction(function () use ($detail): void {
            DB::statement('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $this->get($detail)->assertOk()->assertInertia(fn (Assert $page) => $page
                ->where('card.image.alt', 'Revision 4')->where('card.catalogEntries.0.distributions.0.product', 'Revision 4'));
        });
        // A surrounding READ COMMITTED transaction cannot prove the edit was irrelevant.
        DB::transaction(function () use ($detail, $editor, &$edit): void {
            $edit = fn () => $editor->scalar('SELECT pg_current_xact_id()');
            $this->get($detail)->assertServiceUnavailable();
            $this->assertNull($edit);
        });
        $entry->update(['is_visible' => false]);
        $this->get($detail)->assertNotFound();
        $this->get($list)->assertOk()->assertInertia(fn (Assert $page) => $page->has('expansion.cards.data', 0));
    }

    public static function editPoints(): array
    {
        return [
            'after the assembly query' => ['card_assemblies'],
            'after the member printing query' => ['card_printings'],
        ];
    }

    #[DataProvider('editPoints')]
    public function test_assembly_never_projects_private_data_committed_during_its_read(string $editAfterTable): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();
        config(['game-images.disk' => 'public']);
        Storage::fake('public');

        $game = Game::factory()->create(['slug' => 'pokemon']);
        $edition = $this->edition($this->expansion($this->catalog($game)));
        $card = $this->cardDefinition(game: $game);
        $card->update(['is_visible' => true]);
        $left = $this->printing($card, $edition, 'left-piece');
        $right = $this->printing($card, $edition, 'right-piece');
        foreach ([$left, $right] as $piece) {
            $piece->catalogEntries()->sole()->update(['is_visible' => true]);
            $piece->update(['is_visible' => true, 'name' => ucfirst($piece->key)]);
        }
        $this->saveCatalog($right->images()->make(), [
            'image' => UploadedFile::fake()->image('public.png', 32, 16), 'alt_text' => ['en' => 'Public image'],
        ]);
        $assembly = $game->cardAssemblies()->create([
            'key' => 'panorama', 'name' => 'Panorama', 'type' => 'panorama', 'profile' => 'meld',
            'sources' => [['url' => 'https://example.test/panorama', 'organization' => 'Archive', 'kind' => 'observation', 'accessed_on' => '2026-11-30']],
        ]);
        $assembly->members()->create(['slot' => 'left', 'printing_id' => $left->id]);
        $assembly->members()->create(['slot' => 'right', 'printing_id' => $right->id]);
        $assembly->update(['is_visible' => true]);

        config(['database.connections.card_publication_editor' => config('database.connections.pgsql')]);
        $editor = DB::connection('card_publication_editor');
        $this->beforeApplicationDestroyed(fn () => DB::purge('card_publication_editor'));
        $this->assertSame('gamestackr_testing', $editor->scalar('SELECT current_database()'));
        $this->assertSame($this->isolatedSchema, $editor->scalar('SELECT current_schema()'));
        $edited = false;
        $assemblyLoaded = false;
        DB::listen(function (QueryExecuted $query) use ($editor, $right, $editAfterTable, &$edited, &$assemblyLoaded): void {
            if ($edited || $query->connectionName !== 'pgsql') {
                return;
            }
            $assemblyLoaded = $assemblyLoaded || str_starts_with($query->sql, 'select * from "card_assemblies"');
            if (! $assemblyLoaded || ! str_starts_with($query->sql, 'select * from "'.$editAfterTable.'"')) {
                return;
            }
            $edited = true;
            // Commit the edit during the graph load, before it reads the member's media.
            $editor->transaction(function () use ($right): void {
                $piece = CardPrinting::on('card_publication_editor')->findOrFail($right->id);
                $piece->update(['is_visible' => false, 'name' => 'PRIVATE MEMBER NAME']);
                $piece->images()->sole()->update(['alt_text' => ['en' => 'PRIVATE MEMBER IMAGE']]);
            });
        });

        $url = '/en/pokemon/cards/printings/left-piece?assembly=panorama';
        $response = $this->get($url)->assertOk();
        $this->assertTrue($edited);
        $response->assertDontSee('PRIVATE MEMBER NAME')->assertDontSee('PRIVATE MEMBER IMAGE')
            ->assertInertia(fn (Assert $page) => $page->has('card.assemblies', 1)->where('card.selected.assemblyKey', 'panorama')
                ->where('card.assemblies.0.members.1.printing.title.value', 'Right-piece')
                ->where('card.assemblies.0.members.1.printing.image.alt', 'Public image'));
        $this->get($url)->assertOk()->assertDontSee('PRIVATE MEMBER NAME')->assertDontSee('PRIVATE MEMBER IMAGE')
            ->assertInertia(fn (Assert $page) => $page->has('card.assemblies', 0)->where('card.selected.assemblyKey', null)
                ->where('localizedUrls.fr', '/fr/pokemon/cartes/versions/left-piece'));
    }
}

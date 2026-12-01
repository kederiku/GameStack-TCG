<?php

namespace Tests\Feature\Cards;

use App\Actions\Cards\CopyCardVariant;
use App\Actions\Cards\CreateSimpleCard;
use App\Models\Card;
use App\Models\CardPrintingPart;
use App\Models\Expansion;
use App\Models\ExpansionEdition;
use App\Models\Game;
use Illuminate\Database\Connection;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardLockOrderTest extends TestCase
{
    use BuildsCards;
    use UsesIsolatedSchema;

    private function secondConnection(): Connection
    {
        config(['database.connections.card_lock_order' => config('database.connections.pgsql')]);
        $writer = DB::connection('card_lock_order');
        $this->assertSame('gamestackr_testing', $writer->scalar('SELECT current_database()'));
        $this->assertSame($this->isolatedSchema, $writer->scalar('SELECT current_schema()'));
        $writer->statement("SET lock_timeout TO '250ms'");
        $this->beforeApplicationDestroyed(fn () => DB::purge('card_lock_order'));

        return $writer;
    }

    public function test_source_market_assignment_serializes_with_deletion(): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate')->assertSuccessful();
        $card = $this->cardDefinition();
        $market = $this->market();
        $this->secondConnection();
        $source = [['url' => 'https://example.test/market', 'kind' => 'publisher', 'organization' => 'Publisher',
            'accessed_on' => '2026-12-01', 'scope' => ['market_id' => $market->id]]];
        DB::transaction(function () use ($card, $market, $source): void {
            $card->update(['sources' => $source]);
            try {
                $market->on('card_lock_order')->findOrFail($market->id)->delete();
                $this->fail('A pending assignment must hold the source market.');
            } catch (QueryException $error) {
                $this->assertSame('55P03', $error->getCode());
                $this->assertStringContainsString('markets', $error->getSql());
            }
        });
        $this->expectException(ValidationException::class);
        $market->on('card_lock_order')->findOrFail($market->id)->delete();
    }

    public function test_simple_card_locks_the_scalar_translation_locale_before_the_game(): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate')->assertSuccessful();
        app()->setLocale('fr');
        $game = Game::factory()->create(['card_profile_key' => 'pokemon']);
        $french = $this->language('fr', 'Français');
        $japanese = $this->language('ja', 'Japonais');
        $edition = $this->edition($this->expansion($this->catalog($game, $japanese)), $japanese);
        $writer = $this->secondConnection();
        $gameLocks = [];
        $writer->listen(function (QueryExecuted $query) use (&$gameLocks): void {
            if ($query->connectionName === 'card_lock_order' && str_contains($query->sql, 'from "games"') && str_contains($query->sql, 'for update')) {
                $gameLocks[] = $query->sql;
            }
        });
        $create = fn () => app(CreateSimpleCard::class)->handle(
            Game::on('card_lock_order')->findOrFail($game->id),
            ExpansionEdition::on('card_lock_order')->findOrFail($edition->id),
            ['key' => 'simple', 'name' => '原名', 'reference_language_id' => $japanese->id, 'display_name' => 'Titre'],
            ['key' => 'normal', 'language_id' => $japanese->id],
        );
        DB::transaction(function () use ($french, $create, &$gameLocks): void {
            $french->newQuery()->whereKey($french->id)->lockForUpdate()->firstOrFail();
            try {
                $create();
                $this->fail('The held French language must block the writer.');
            } catch (QueryException $error) {
                $this->assertSame('55P03', $error->getCode());
                $this->assertStringContainsString('from "languages"', $error->getSql());
                $this->assertContains('fr', $error->getBindings());
                $this->assertSame([], $gameLocks, 'French must be locked before the game.');
            }
        });
        $created = $create();
        $this->assertSame(['fr' => 'Titre'], $created->placements()->sole()->part->card->getTranslations('display_name'));
        $this->assertSame($japanese->id, $created->languages()->sole()->language_id);
    }

    public function test_series_move_waits_before_locking_an_expansion_in_a_multiedition_copy(): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate')->assertSuccessful();
        $card = $this->cardDefinition();
        $catalog = $this->catalog($card->game);
        $seriesA = $this->series($catalog, 'series-a');
        $seriesB = $this->series($catalog, 'series-b');
        $expansion = $this->expansion($catalog, $seriesA);
        $source = $this->printing($card, $this->edition($expansion));
        $otherEdition = $this->edition($this->expansion($catalog, $seriesB, 'other'));
        $source->catalogEntries()->create(['edition_id' => $otherEdition->id]);
        $writer = $this->secondConnection();
        $move = fn () => Expansion::on('card_lock_order')->findOrFail($expansion->id)->update(['series_id' => $seriesB->id]);
        $expansionLocks = [];
        $blocked = false;
        $writer->listen(function (QueryExecuted $query) use (&$blocked, &$expansionLocks, $move): void {
            if (! str_contains($query->sql, 'for update')) {
                return;
            }
            if ($query->connectionName === 'card_lock_order' && str_contains($query->sql, 'from "expansions"')) {
                $expansionLocks[] = $query->sql;
            }
            if ($blocked || $query->connectionName !== 'pgsql' || ! str_contains($query->sql, 'from "series"')) {
                return;
            }
            $blocked = true;
            // At this point the copy owns both series but has not yet requested either expansion.
            try {
                $move();
                $this->fail('The copy must block the concurrent move.');
            } catch (QueryException $error) {
                $this->assertSame('55P03', $error->getCode());
                $this->assertSame([], $expansionLocks, 'The move held the expansion while waiting for its parent.');
                $this->assertStringContainsString('for update', $error->getSql());
            }
        });

        $copy = app(CopyCardVariant::class)->handle($source, ['key' => 'copy']);
        $this->assertTrue($blocked);
        $this->assertSame(2, $copy->catalogEntries()->count());
        $this->assertTrue($move());
        $this->assertSame($seriesB->id, $expansion->fresh()->series_id);
    }

    public function test_card_creation_waits_for_its_reference_language_before_locking_the_game(): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate')->assertSuccessful();

        $game = Game::factory()->create(['card_profile_key' => 'pokemon']);
        $language = $this->language('ja', 'Japanese');
        $owner = DB::connection();
        config(['database.connections.card_lock_order' => config('database.connections.pgsql')]);
        $writer = DB::connection('card_lock_order');
        $gameLocks = [];
        $writer->listen(function (QueryExecuted $query) use (&$gameLocks): void {
            if ($query->connectionName === 'card_lock_order'
                && str_contains($query->sql, 'from "games"')
                && str_contains($query->sql, 'for update')) {
                $gameLocks[] = $query->sql;
            }
        });

        $this->assertSame('gamestackr_testing', $writer->scalar('SELECT current_database()'));
        $this->assertSame($this->isolatedSchema, $writer->scalar('SELECT current_schema()'));

        $attributes = [
            'game_id' => $game->id, 'reference_language_id' => $language->id,
            'key' => 'reference', 'name' => 'Reference without a translation',
        ];
        $writer->statement("SET lock_timeout TO '250ms'");
        $owner->beginTransaction();
        try {
            $language->newQuery()->whereKey($language->id)->lockForUpdate()->firstOrFail();

            try {
                $this->saveCatalog((new Card)->setConnection('card_lock_order'), $attributes);
                $this->fail('The held language row must block the card writer.');
            } catch (QueryException $error) {
                $this->assertSame('55P03', $error->getCode());
                $this->assertSame([], $gameLocks, 'The writer took the game lock before waiting for the language.');
                $this->assertStringContainsString('from "languages"', $error->getSql());
                $this->assertStringContainsString('for update', $error->getSql());
            }

            $owner->commit();
            $card = $this->saveCatalog((new Card)->setConnection('card_lock_order'), $attributes);
            $this->assertSame($language->id, $card->fresh()->reference_language_id);
            $this->assertCount(1, $gameLocks);
        } finally {
            if ($owner->transactionLevel() > 0) {
                $owner->rollBack();
            }
            DB::purge('card_lock_order');
        }
    }

    public function test_a_projected_placement_waits_for_its_printing_before_locking_the_placement(): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate')->assertSuccessful();

        $card = $this->cardDefinition();
        $printing = $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
        $placement = $printing->placements()->sole();
        $owner = DB::connection();
        config(['database.connections.card_lock_order' => config('database.connections.pgsql')]);
        $writer = DB::connection('card_lock_order');
        $rowLocks = [];
        $writer->listen(function (QueryExecuted $query) use (&$rowLocks): void {
            if ($query->connectionName !== 'card_lock_order' || ! str_contains($query->sql, 'for update')) {
                return;
            }
            foreach (['card_printings', 'card_printing_parts'] as $table) {
                if (str_contains($query->sql, 'from "'.$table.'"')) {
                    $rowLocks[] = $table;
                }
            }
        });
        $this->assertSame('gamestackr_testing', $writer->scalar('SELECT current_database()'));
        $this->assertSame($this->isolatedSchema, $writer->scalar('SELECT current_schema()'));

        $projected = CardPrintingPart::on('card_lock_order')->select('id', 'lock_version')->findOrFail($placement->id);
        $projected->printed_snapshot = [
            'version' => 1,
            'fields' => ['name' => ['status' => 'known', 'value' => [
                ['language_id' => $card->reference_language_id, 'text' => 'Printed title'],
            ]]],
            'blocks' => ['status' => 'unknown'],
        ];
        $writer->statement("SET lock_timeout TO '250ms'");
        $owner->beginTransaction();
        try {
            $printing->newQuery()->whereKey($printing->id)->lockForUpdate()->firstOrFail();

            try {
                $projected->save();
                $this->fail('The held printing row must block the placement writer.');
            } catch (QueryException $error) {
                $this->assertSame('55P03', $error->getCode());
                $this->assertSame([], $rowLocks, 'The writer took the placement lock before waiting for the printing.');
                $this->assertStringContainsString('from "card_printings"', $error->getSql());
                $this->assertStringContainsString('for update', $error->getSql());
            }

            $owner->commit();
            $this->assertTrue($projected->save());
            $this->assertSame(['card_printings', 'card_printing_parts'], $rowLocks);
            $this->assertSame('Printed title', $placement->fresh()->printed_snapshot['fields']['name']['value'][0]['text']);
        } finally {
            if ($owner->transactionLevel() > 0) {
                $owner->rollBack();
            }
            DB::purge('card_lock_order');
        }
    }
}

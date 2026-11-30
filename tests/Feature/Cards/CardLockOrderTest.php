<?php

namespace Tests\Feature\Cards;

use App\Models\Card;
use App\Models\Game;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardLockOrderTest extends TestCase
{
    use BuildsCards;
    use UsesIsolatedSchema;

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
}

<?php

namespace Tests\Feature\Cards;

use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardUpgradeTest extends TestCase
{
    use UsesIsolatedSchema;

    public function test_additive_upgrade_preserves_catalog_and_backfills_game_ids(): void
    {
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--path' => [
            'database/migrations/2026_11_24_000000_create_accounts_tables.php',
            'database/migrations/2026_11_24_000100_create_cache_tables.php',
            'database/migrations/2026_11_24_000200_create_jobs_tables.php',
            'database/migrations/2026_11_24_000300_create_games_table.php',
            'database/migrations/2026_11_24_000400_create_catalog_tables.php',
        ]])->assertSuccessful();

        $user = DB::table('users')->insertGetId([
            'name' => 'Existing admin', 'email' => 'existing@example.test',
            'password' => 'fixture-hash', 'is_admin' => true,
        ]);
        $game = DB::table('games')->insertGetId(['name' => 'Pokémon custom', 'slug' => 'pokemon']);
        $foreignGame = DB::table('games')->insertGetId(['name' => 'Manual game', 'slug' => 'manual-game']);
        $language = DB::table('languages')->insertGetId(['code' => 'ja', 'name' => 'Japanese']);
        $catalog = DB::table('catalogs')->insertGetId([
            'game_id' => $game, 'default_language_id' => $language, 'key' => 'japanese', 'name' => 'Edited catalog',
        ]);
        $expansion = DB::table('expansions')->insertGetId([
            'catalog_id' => $catalog, 'key' => 'first-set', 'name' => 'Custom set', 'type' => 'main',
            'display_name' => '{"ja":"最初のセット"}', 'sort_order' => 300,
        ]);
        $edition = DB::table('expansion_editions')->insertGetId([
            'expansion_id' => $expansion, 'language_id' => $language, 'name' => '初版',
            'image' => 'catalog/hand-edited-cover.avif', 'official_code' => 'abc-1',
            'status' => 'announced', 'is_visible' => false,
        ]);
        $market = DB::table('markets')->insertGetId(['key' => 'japan', 'name' => 'Japan']);
        $release = DB::table('expansion_releases')->insertGetId([
            'edition_id' => $edition, 'market_id' => $market, 'channel' => 'event', 'status' => 'announced',
            'announced_period' => '{"ja":"11月"}', 'reference_announced_period' => 'November',
        ]);
        $records = [
            'expansion_releases' => [$release, []],
            'users' => [$user, []], 'games' => [$game, ['card_profile_key']], 'catalogs' => [$catalog, []],
            'expansions' => [$expansion, ['game_id']], 'expansion_editions' => [$edition, ['game_id']],
        ];
        $before = [];
        foreach ($records as $table => [$id]) {
            $before[$table] = (array) DB::table($table)->where('id', $id)->first();
        }

        $this->artisan('migrate', [
            '--path' => [
                'database/migrations/2026_11_30_000100_add_card_profiles_and_definitions.php',
                'database/migrations/2026_11_30_000200_create_card_printings.php',
            ],
        ])->assertSuccessful();

        foreach ($records as $table => [$id, $newFields]) {
            $this->assertSame($before[$table], Arr::except((array) DB::table($table)->where('id', $id)->first(), $newFields));
        }
        $this->assertDatabaseHas('games', ['id' => $game, 'card_profile_key' => 'pokemon']);
        $this->assertDatabaseHas('games', ['id' => $foreignGame, 'card_profile_key' => null]);
        $this->assertDatabaseHas('expansions', ['id' => $expansion, 'game_id' => $game]);
        $this->assertDatabaseHas('expansion_editions', ['id' => $edition, 'game_id' => $game, 'image' => 'catalog/hand-edited-cover.avif']);

        foreach (['expansions' => $expansion, 'expansion_editions' => $edition] as $table => $id) {
            $this->assertThrows(
                fn () => DB::transaction(fn () => DB::table($table)->where('id', $id)->update(['game_id' => $foreignGame])),
                fn (QueryException $error) => $error->getCode() === '23503',
            );
        }
    }
}

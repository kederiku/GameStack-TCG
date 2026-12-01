<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table): void {
            $table->string('card_profile_key')->nullable();
        });

        // Keep the historical mapping fixed even if a game or profile is renamed later.
        DB::table('games')->whereIn('slug', [
            'pokemon', 'magic', 'yu-gi-oh', 'one-piece', 'lorcana', 'flesh-and-blood',
            'final-fantasy-tcg', 'star-wars-unlimited', 'altered', 'riftbound', 'naruto-mythos', 'cyberpunk',
        ])->update(['card_profile_key' => DB::raw('slug')]);

        $this->addCatalogOwnership();
        $this->createDefinitions();
    }

    private function addCatalogOwnership(): void
    {
        Schema::table('catalogs', function (Blueprint $table): void {
            $table->unique(['id', 'game_id']);
        });

        Schema::table('expansions', function (Blueprint $table): void {
            $table->foreignId('game_id')->nullable();
        });

        DB::statement('UPDATE expansions SET game_id = catalogs.game_id
            FROM catalogs WHERE expansions.catalog_id = catalogs.id');

        Schema::table('expansions', function (Blueprint $table): void {
            $table->foreignId('game_id')->change();
            $table->unique(['id', 'game_id']);
            $table->foreign(['catalog_id', 'game_id'])->references(['id', 'game_id'])->on('catalogs')->restrictOnDelete();
        });

        Schema::table('expansion_editions', function (Blueprint $table): void {
            $table->foreignId('game_id')->nullable();
        });

        DB::statement('UPDATE expansion_editions SET game_id = expansions.game_id
            FROM expansions WHERE expansion_editions.expansion_id = expansions.id');

        Schema::table('expansion_editions', function (Blueprint $table): void {
            $table->foreignId('game_id')->change();
            $table->unique(['id', 'game_id']);
            $table->foreign(['expansion_id', 'game_id'])->references(['id', 'game_id'])->on('expansions')->restrictOnDelete();
        });
    }

    private function createDefinitions(): void
    {
        Schema::create('cards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->foreignId('reference_language_id')->index()->constrained('languages')->restrictOnDelete();
            $table->string('key');
            $table->string('name');
            $table->jsonb('display_name')->default('{}');
            $table->text('reference_description')->nullable();
            $table->jsonb('description')->default('{}');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(false);
            $table->date('verified_on')->nullable();
            $table->jsonb('sources')->default('[]');
            $table->jsonb('external_references')->default('[]');
            $table->timestamps();
            $table->unique(['game_id', 'key']);
            $table->unique(['id', 'game_id']);
            $table->index(['game_id', 'is_visible']);
        });

        Schema::create('card_parts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('card_id');
            $table->foreignId('game_id');
            $table->string('key');
            $table->string('role')->default('main');
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->jsonb('display_name')->default('{}');
            $table->text('reference_flavor_text')->nullable();
            $table->jsonb('flavor_text')->default('{}');
            $table->integer('sort_order')->default(0);
            $table->integer('profile_version')->default(1);
            $table->integer('lock_version')->default(1);
            $table->jsonb('characteristics')->default('{}');
            $table->timestamps();
            $table->unique(['card_id', 'key']);
            $table->unique(['id', 'game_id']);
            $table->unique(['id', 'card_id', 'game_id']);
            $table->foreign(['card_id', 'game_id'])->references(['id', 'game_id'])->on('cards')->restrictOnDelete();
        });

        Schema::create('card_abilities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('card_part_id');
            $table->foreignId('game_id');
            $table->string('key');
            $table->string('kind');
            $table->string('name')->nullable();
            $table->jsonb('display_name')->default('{}');
            $table->text('reference_text')->nullable();
            $table->jsonb('text')->default('{}');
            $table->integer('sort_order')->default(0);
            $table->integer('lock_version')->default(1);
            $table->jsonb('cost')->default('[]');
            $table->string('value', 64)->nullable();
            $table->timestamps();
            $table->unique(['card_part_id', 'key']);
            $table->foreign(['card_part_id', 'game_id'])->references(['id', 'game_id'])->on('card_parts')->restrictOnDelete();
        });

        Schema::create('card_relations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('source_card_id');
            $table->foreignId('target_card_id')->index();
            $table->foreignId('game_id');
            $table->string('type');
            $table->text('notes')->nullable();
            $table->jsonb('sources');
            $table->timestamps();
            $table->unique(['source_card_id', 'target_card_id', 'type']);
            $table->foreign(['source_card_id', 'game_id'])->references(['id', 'game_id'])->on('cards')->restrictOnDelete();
            $table->foreign(['target_card_id', 'game_id'])->references(['id', 'game_id'])->on('cards')->restrictOnDelete();
        });

        DB::statement("ALTER TABLE card_relations ADD CONSTRAINT card_relations_pair_check
            CHECK (source_card_id <> target_card_id
                AND (type = 'functional_reprint' OR source_card_id < target_card_id))");
    }

    public function down(): void
    {
        Schema::dropIfExists('card_relations');
        Schema::dropIfExists('card_abilities');
        Schema::dropIfExists('card_parts');
        Schema::dropIfExists('cards');

        Schema::table('expansion_editions', function (Blueprint $table): void {
            $table->dropForeign(['expansion_id', 'game_id']);
            $table->dropUnique(['id', 'game_id']);
            $table->dropColumn('game_id');
        });

        Schema::table('expansions', function (Blueprint $table): void {
            $table->dropForeign(['catalog_id', 'game_id']);
            $table->dropUnique(['id', 'game_id']);
            $table->dropColumn('game_id');
        });

        Schema::table('catalogs', function (Blueprint $table): void {
            $table->dropUnique(['id', 'game_id']);
        });

        Schema::table('games', function (Blueprint $table): void {
            $table->dropColumn('card_profile_key');
        });
    }
};

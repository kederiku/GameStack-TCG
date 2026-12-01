<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expansion_releases', function (Blueprint $table): void {
            $table->unique(['id', 'edition_id']);
        });

        $this->createPrintings();
        $this->createSurfaces();
        $this->createPrintingMetadata();
        $this->createCatalogue();
        $this->createAssemblies();
    }

    private function createPrintings(): void
    {
        Schema::create('card_variant_groups', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->string('key');
            $table->string('name');
            $table->jsonb('display_name')->default('{}');
            $table->timestamps();
            $table->unique(['game_id', 'key']);
            $table->unique(['id', 'game_id']);
        });

        Schema::create('card_printings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('game_id');
            $table->foreignId('variant_group_id')->index();
            $table->string('key');
            $table->string('name');
            $table->jsonb('display_name')->default('{}');
            $table->string('object_type')->default('card');
            $table->string('language_mode')->default('unknown');
            $table->decimal('width_mm', 7, 2)->nullable();
            $table->decimal('height_mm', 7, 2)->nullable();
            $table->string('material')->nullable();
            $table->bigInteger('print_quantity')->nullable();
            $table->text('notes')->nullable();
            $table->jsonb('sources')->default('[]');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(false);
            $table->timestamps();
            $table->unique(['game_id', 'key']);
            $table->unique(['id', 'game_id']);
            $table->index(['game_id', 'is_visible']);
            $table->foreign(['variant_group_id', 'game_id'])->references(['id', 'game_id'])->on('card_variant_groups')->restrictOnDelete();
        });
        DB::statement("ALTER TABLE card_printings ADD CONSTRAINT card_printings_language_mode_check
            CHECK (language_mode IN ('known', 'textless', 'unknown'))");
        DB::statement('ALTER TABLE card_printings ADD CONSTRAINT card_printings_dimensions_check
            CHECK (width_mm > 0 AND height_mm > 0 AND print_quantity > 0)');

        Schema::create('card_printing_languages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('printing_id');
            $table->foreignId('game_id');
            $table->foreignId('language_id')->index()->constrained()->restrictOnDelete();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->unique(['printing_id', 'language_id']);
            $table->foreign(['printing_id', 'game_id'])->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
        });
        DB::statement('CREATE UNIQUE INDEX card_printing_languages_one_primary ON card_printing_languages (printing_id) WHERE is_primary');
    }

    private function createSurfaces(): void
    {
        Schema::create('card_printing_sides', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('printing_id');
            $table->foreignId('game_id');
            $table->string('side');
            $table->string('role')->default('standard');
            $table->integer('sort_order')->default(0);
            $table->string('name')->nullable();
            $table->jsonb('display_name')->default('{}');
            $table->string('illustration_credit')->nullable();
            $table->timestamps();
            $table->unique(['printing_id', 'side']);
            $table->unique(['id', 'printing_id', 'game_id']);
            $table->foreign(['printing_id', 'game_id'])->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
        });
        DB::statement("ALTER TABLE card_printing_sides ADD CONSTRAINT card_printing_sides_side_check CHECK (side IN ('front', 'back'))");

        Schema::create('card_printing_states', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('side_id');
            $table->foreignId('printing_id');
            $table->foreignId('game_id');
            $table->string('key');
            $table->string('name')->nullable();
            $table->jsonb('display_name')->default('{}');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['side_id', 'key']);
            $table->unique(['id', 'side_id', 'printing_id', 'game_id'], 'card_printing_states_surface_identity');
            $table->index('printing_id');
            $table->foreign(['side_id', 'printing_id', 'game_id'], 'card_printing_states_side_owner')
                ->references(['id', 'printing_id', 'game_id'])->on('card_printing_sides')->restrictOnDelete();
        });
        DB::statement('CREATE UNIQUE INDEX card_printing_states_one_default ON card_printing_states (side_id) WHERE is_default');

        Schema::create('card_printing_parts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('state_id');
            $table->foreignId('side_id');
            $table->foreignId('printing_id')->index();
            $table->foreignId('game_id');
            $table->foreignId('card_part_id')->index();
            $table->string('key');
            $table->string('fragment_key')->nullable();
            $table->string('role')->default('rules');
            $table->integer('sort_order')->default(0);
            $table->smallInteger('orientation')->default(0);
            $table->jsonb('printed_snapshot')->default('{"version":1,"fields":{},"blocks":{"status":"unknown"}}');
            $table->integer('lock_version')->default(1);
            $table->timestamps();
            $table->unique(['state_id', 'key']);
            $table->unique(['id', 'printing_id', 'game_id']);
            $table->unique(['id', 'printing_id', 'card_part_id', 'game_id'], 'card_printing_parts_part_identity');
            $table->foreign(['state_id', 'side_id', 'printing_id', 'game_id'], 'card_printing_parts_state_owner')
                ->references(['id', 'side_id', 'printing_id', 'game_id'])->on('card_printing_states')->restrictOnDelete();
            $table->foreign(['card_part_id', 'game_id'])->references(['id', 'game_id'])->on('card_parts')->restrictOnDelete();
        });
        DB::statement("ALTER TABLE card_printing_parts ADD CONSTRAINT card_printing_parts_role_check
            CHECK (role IN ('rules', 'visual-reference'))");
    }

    private function createPrintingMetadata(): void
    {
        Schema::create('card_references', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('printing_id');
            $table->foreignId('game_id');
            $table->foreignId('placement_id')->nullable()->index();
            $table->string('type');
            $table->string('namespace')->nullable();
            $table->string('value');
            $table->string('denominator')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->index('printing_id');
            $table->foreign(['printing_id', 'game_id'])->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
            $table->foreign(['placement_id', 'printing_id', 'game_id'], 'card_references_placement_owner')
                ->references(['id', 'printing_id', 'game_id'])->on('card_printing_parts')->restrictOnDelete();
        });
        DB::statement('CREATE UNIQUE INDEX card_references_one_primary ON card_references (printing_id) WHERE is_primary');

        Schema::create('card_trait_terms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->string('dimension');
            $table->string('key');
            $table->string('name');
            $table->jsonb('display_name')->default('{}');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['game_id', 'dimension', 'key']);
            $table->unique(['id', 'dimension', 'game_id']);
        });
        DB::statement("ALTER TABLE card_trait_terms ADD CONSTRAINT card_trait_terms_dimension_check
            CHECK (dimension IN ('rarity', 'finish', 'texture', 'pattern', 'frame', 'border', 'stamp', 'print_run', 'security', 'printed_signature'))");

        Schema::create('card_printing_traits', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('printing_id');
            $table->foreignId('game_id');
            $table->foreignId('side_id')->nullable()->index();
            $table->foreignId('term_id')->index();
            $table->string('dimension');
            $table->timestamps();
            $table->foreign(['printing_id', 'game_id'])->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
            $table->foreign(['side_id', 'printing_id', 'game_id'], 'card_printing_traits_side_owner')
                ->references(['id', 'printing_id', 'game_id'])->on('card_printing_sides')->restrictOnDelete();
            $table->foreign(['term_id', 'dimension', 'game_id'], 'card_printing_traits_term_owner')
                ->references(['id', 'dimension', 'game_id'])->on('card_trait_terms')->restrictOnDelete();
        });
        DB::statement('CREATE UNIQUE INDEX card_printing_traits_distinct_terms
            ON card_printing_traits (printing_id, side_id, term_id) NULLS NOT DISTINCT');
        DB::statement("CREATE UNIQUE INDEX card_printing_traits_single_dimensions
            ON card_printing_traits (printing_id, side_id, dimension) NULLS NOT DISTINCT
            WHERE dimension IN ('rarity', 'frame', 'border')");

        Schema::create('card_printing_relations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('source_printing_id');
            $table->foreignId('target_printing_id')->index();
            $table->foreignId('game_id');
            $table->string('type');
            $table->text('notes')->nullable();
            $table->jsonb('sources');
            $table->timestamps();
            $table->unique(['source_printing_id', 'target_printing_id', 'type'], 'card_printing_relations_pair');
            $table->foreign(['source_printing_id', 'game_id'], 'card_printing_relations_source_owner')
                ->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
            $table->foreign(['target_printing_id', 'game_id'], 'card_printing_relations_target_owner')
                ->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
        });
        DB::statement('ALTER TABLE card_printing_relations ADD CONSTRAINT card_printing_relations_pair_check
            CHECK (source_printing_id <> target_printing_id)');
    }

    private function createCatalogue(): void
    {
        Schema::create('card_catalog_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('printing_id');
            $table->foreignId('edition_id');
            $table->foreignId('game_id');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(false);
            $table->timestamps();
            $table->unique(['printing_id', 'edition_id']);
            $table->unique(['id', 'edition_id', 'game_id']);
            $table->index(['edition_id', 'is_visible', 'sort_order']);
            $table->foreign(['printing_id', 'game_id'])->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
            $table->foreign(['edition_id', 'game_id'])->references(['id', 'game_id'])->on('expansion_editions')->restrictOnDelete();
        });

        Schema::create('card_distributions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('catalog_entry_id')->index();
            $table->foreignId('edition_id');
            $table->foreignId('game_id');
            $table->foreignId('release_id')->nullable()->index();
            $table->foreignId('market_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->string('channel')->nullable();
            $table->date('released_on')->nullable();
            $table->string('announced_period')->nullable();
            $table->string('product')->nullable();
            $table->text('notes')->nullable();
            $table->jsonb('sources')->default('[]');
            $table->timestamps();
            $table->foreign(['catalog_entry_id', 'edition_id', 'game_id'], 'card_distributions_entry_owner')
                ->references(['id', 'edition_id', 'game_id'])->on('card_catalog_entries')->restrictOnDelete();
            $table->foreign(['release_id', 'edition_id'])->references(['id', 'edition_id'])->on('expansion_releases')->restrictOnDelete();
        });
        DB::statement('ALTER TABLE card_distributions ADD CONSTRAINT card_distributions_release_metadata_check
            CHECK (release_id IS NULL OR (market_id IS NULL AND channel IS NULL AND released_on IS NULL AND announced_period IS NULL))');
        DB::statement('ALTER TABLE card_distributions ADD CONSTRAINT card_distributions_date_precision_check
            CHECK (released_on IS NULL OR announced_period IS NULL)');
    }

    private function createAssemblies(): void
    {
        Schema::create('card_assemblies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('game_id')->constrained()->restrictOnDelete();
            $table->foreignId('result_card_id')->nullable()->index();
            $table->string('key');
            $table->string('name');
            $table->jsonb('display_name')->default('{}');
            $table->string('type');
            $table->string('profile');
            $table->jsonb('custom_slots')->default('[]');
            $table->boolean('is_visible')->default(false);
            $table->jsonb('sources')->default('[]');
            $table->timestamps();
            $table->unique(['game_id', 'key']);
            $table->unique(['id', 'game_id']);
            $table->unique(['id', 'game_id', 'type']);
            $table->unique(['id', 'game_id', 'result_card_id']);
            $table->index(['game_id', 'is_visible']);
            $table->foreign(['result_card_id', 'game_id'])->references(['id', 'game_id'])->on('cards')->restrictOnDelete();
        });
        DB::statement("ALTER TABLE card_assemblies ADD CONSTRAINT card_assemblies_result_check
            CHECK ((type = 'functional' AND result_card_id IS NOT NULL) OR (type = 'panorama' AND result_card_id IS NULL))");

        Schema::create('card_assembly_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('assembly_id');
            $table->foreignId('game_id');
            $table->string('assembly_type');
            $table->foreignId('result_card_id')->nullable();
            $table->foreignId('printing_id')->index();
            $table->foreignId('placement_id')->nullable()->index();
            $table->foreignId('card_part_id')->nullable()->index();
            $table->string('slot');
            $table->smallInteger('orientation')->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['assembly_id', 'slot']);
            $table->foreign(['assembly_id', 'game_id', 'assembly_type'], 'card_assembly_members_assembly_owner')
                ->references(['id', 'game_id', 'type'])->on('card_assemblies')->restrictOnDelete();
            $table->foreign(['assembly_id', 'game_id', 'result_card_id'], 'card_assembly_members_result_owner')
                ->references(['id', 'game_id', 'result_card_id'])->on('card_assemblies')->restrictOnDelete();
            $table->foreign(['printing_id', 'game_id'])->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
            $table->foreign(['placement_id', 'printing_id', 'card_part_id', 'game_id'], 'card_assembly_members_placement_owner')
                ->references(['id', 'printing_id', 'card_part_id', 'game_id'])->on('card_printing_parts')->restrictOnDelete();
            $table->foreign(['card_part_id', 'result_card_id', 'game_id'], 'card_assembly_members_part_owner')
                ->references(['id', 'card_id', 'game_id'])->on('card_parts')->restrictOnDelete();
        });
        DB::statement("ALTER TABLE card_assembly_members ADD CONSTRAINT card_assembly_members_result_check
            CHECK ((assembly_type = 'functional' AND result_card_id IS NOT NULL AND placement_id IS NOT NULL)
                OR (assembly_type = 'panorama' AND result_card_id IS NULL))");
        DB::statement('ALTER TABLE card_assembly_members ADD CONSTRAINT card_assembly_members_placement_check
            CHECK ((placement_id IS NULL) = (card_part_id IS NULL))');
    }

    public function down(): void
    {
        foreach ([
            'card_assembly_members', 'card_assemblies', 'card_distributions', 'card_catalog_entries',
            'card_printing_relations', 'card_printing_traits', 'card_trait_terms', 'card_references',
            'card_printing_parts', 'card_printing_states', 'card_printing_sides', 'card_printing_languages',
            'card_printings', 'card_variant_groups',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::table('expansion_releases', function (Blueprint $table): void {
            $table->dropUnique(['id', 'edition_id']);
        });
    }
};

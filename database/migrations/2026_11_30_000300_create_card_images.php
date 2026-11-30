<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('game_id');
            $table->foreignId('printing_id')->nullable()->index();
            $table->foreignId('assembly_id')->nullable()->index();
            $table->foreignId('side_id')->nullable()->index();
            $table->foreignId('state_id')->nullable()->index();
            $table->string('image')->index();
            $table->jsonb('alt_text')->default('{}');
            $table->string('role')->default('overview');
            $table->string('kind')->default('provided');
            $table->string('credit')->nullable();
            $table->jsonb('sources')->default('[]');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign(['printing_id', 'game_id'])->references(['id', 'game_id'])->on('card_printings')->restrictOnDelete();
            $table->foreign(['assembly_id', 'game_id'])->references(['id', 'game_id'])->on('card_assemblies')->restrictOnDelete();
            $table->foreign(['side_id', 'printing_id', 'game_id'], 'card_images_side_owner')
                ->references(['id', 'printing_id', 'game_id'])->on('card_printing_sides')->restrictOnDelete();
            $table->foreign(['state_id', 'side_id', 'printing_id', 'game_id'], 'card_images_state_owner')
                ->references(['id', 'side_id', 'printing_id', 'game_id'])->on('card_printing_states')->restrictOnDelete();
        });

        // Composite foreign keys only check rows where every participating value is present.
        DB::statement('ALTER TABLE card_images ADD CONSTRAINT card_images_owner_check CHECK (
            (printing_id IS NULL) <> (assembly_id IS NULL)
            AND (side_id IS NULL OR printing_id IS NOT NULL)
            AND (state_id IS NULL OR side_id IS NOT NULL)
        )');
    }

    public function down(): void
    {
        Schema::dropIfExists('card_images');
    }
};

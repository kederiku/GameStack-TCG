<?php

namespace Tests\Feature\Cards;

use App\Models\Card;
use App\Models\CardImage;
use App\Models\CardPrinting;
use App\Models\CardReference;
use App\Models\CardVariantGroup;
use App\Models\Game;
use App\Services\CatalogImages;
use Closure;
use Database\Seeders\Cards\CardSeedWriter;
use Database\Seeders\ContentLanguagesSeeder;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsCatalog;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardSeedWriterTest extends TestCase
{
    use BuildsCatalog;
    use UsesIsolatedSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();
        config(['game-images.disk' => 'public']);
        Storage::fake('public');

        $game = Game::factory()->create(['slug' => 'lorcana', 'card_profile_key' => 'lorcana']);
        $expansion = $this->expansion($this->catalog($game));
        $this->edition($expansion, $this->language('fr'));
        $this->edition($expansion, $this->language('en'));
        $this->language('de', 'Deutsch');
        $this->language('ja', '日本語');
    }

    public function test_two_localized_printings_share_rules_and_keep_their_own_printed_evidence(): void
    {
        $batches = [$this->batch('fr'), $this->batch('en')];
        $batches[1]['definitions']['synthetic-card']['sources'][0]['url'] = 'https://example.test/fixture/second-rule-source';
        $locks = [];
        DB::listen(static function (QueryExecuted $query) use (&$locks): void {
            if (str_ends_with($query->sql, 'for update')) {
                if (str_contains($query->sql, 'from "languages"')) {
                    $locks[] = $query->bindings[0];
                } elseif (str_contains($query->sql, 'from "games"')) {
                    $locks[] = 'game';
                }
            }
        });

        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 1, 'reused' => 0, 'preserved' => 0],
            'en' => ['resolved' => 1, 'created' => 1, 'reused' => 0, 'preserved' => 0],
        ]], $this->seedBatches($batches));
        $this->assertSame(['de', 'en', 'fr', 'ja', 'game'], array_slice(array_values(array_unique($locks)), 0, 5));

        $card = Card::where('key', 'real-synthetic-card')->sole();
        $part = $card->parts()->sole();
        $ability = $part->abilities()->sole();
        $this->assertSame('en', $card->referenceLanguage->code);
        $this->assertSame('https://example.test/fixture/card', $card->sources[0]['url']);
        $this->assertSame($this->language('de')->id, $card->sources[0]['scope']['language_id']);
        $this->assertArrayNotHasKey('language_code', $card->sources[0]['scope']);
        $this->assertSame('Texte de référence', $card->getTranslation('description', 'fr'));
        $this->assertSame('Reference flavor', $part->reference_flavor_text);
        $this->assertSame('Ambiance', $part->getTranslation('flavor_text', 'fr'));
        $this->assertSame('Updated reference text.', $ability->reference_text);
        $this->assertSame('Effet traduit', $ability->getTranslation('text', 'fr'));

        foreach (['fr' => 'Piochez une carte.', 'en' => 'Draw one card.'] as $code => $text) {
            $printing = $this->printing($code);
            $language = $this->language($code);
            $placement = $printing->placements()->sole();
            $this->assertSame($language->id, $printing->languages()->where('is_primary', true)->sole()->language_id);
            $this->assertSame($language->id, $printing->catalogEntries()->sole()->edition->language_id);
            $this->assertSame($language->id, $printing->sources[0]['scope']['language_id']);
            $this->assertSame($part->id, $placement->card_part_id);
            $this->assertEquals(
                [['language_id' => $language->id, 'text' => $text]],
                $placement->printed_snapshot['blocks']['value'][0]['text']['value'],
            );
            $this->assertSame('007a', $printing->references()->where('is_primary', true)->sole()->value);
            $this->assertSame('catalog-007', $printing->references()->where('type', 'publisher-number')->sole()->value);
            $identity = $printing->references()->where('type', 'source-identity')->sole();
            $this->assertFalse($identity->is_primary);
            $this->assertSame('synthetic-provider', $identity->namespace);
            $this->assertSame('007a', $identity->value);
            $this->assertSame($code, $identity->denominator);
            $this->assertSame('foil', $printing->references()->where('type', 'source-finish')->sole()->value);
            $image = $printing->images()->sole();
            $this->assertSame($this->language('ja')->id, $image->sources[0]['scope']['language_id']);
            $this->assertSame($placement->side_id, $image->side_id);
            $this->assertSame($placement->state_id, $image->state_id);
        }

        $this->assertSame(1, Card::count());
        $this->assertSame(2, CardPrinting::count());
        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 0],
            'en' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 0],
        ]], $this->seedBatches($batches));
    }

    public function test_rerun_preserves_shared_rules_and_manual_media_and_recreates_a_deleted_printing(): void
    {
        $batches = [$this->batch('fr'), $this->batch('en')];
        $this->seedBatches($batches);
        $french = $this->printing('fr');
        $english = $this->printing('en');
        $ability = Card::sole()->parts()->sole()->abilities()->sole();
        $this->saveCatalog($ability, ['reference_text' => 'Effet édité.', 'lock_version' => $ability->lock_version]);
        $this->saveCatalog($french, ['is_visible' => false]);
        $replacement = $this->saveCatalog($french->images()->sole(), [
            'image' => UploadedFile::fake()->image('edited.png', 25, 30),
        ]);
        $primary = $french->references()->where('is_primary', true)->sole();
        $this->saveCatalog($primary, ['value' => 'N° édité']);
        $secondary = $french->references()->where('type', 'publisher-number')->sole();
        $this->saveCatalog($secondary, ['value' => 'Édition spéciale']);
        $deleted = $french->references()->where('type', 'source-finish')->sole();
        $deleted->delete();
        $english->delete();

        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
            'en' => ['resolved' => 1, 'created' => 1, 'reused' => 0, 'preserved' => 0],
        ]], $this->seedBatches($batches));

        $this->assertSame('Effet édité.', $ability->fresh()->reference_text);
        $this->assertSame($replacement->image, $french->images()->sole()->image);
        CatalogImages::disk()->assertExists($replacement->image);
        $this->assertFalse($french->fresh()->is_visible);
        $this->assertSame('N° édité', $french->references()->where('is_primary', true)->sole()->value);
        $this->assertSame('Édition spéciale', $french->references()->where('type', 'publisher-number')->sole()->value);
        $this->assertNotSame($deleted->id, $french->references()->where('type', 'source-finish')->sole()->id);
        $this->assertNotSame($english->id, $this->printing('en')->id);
        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
            'en' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
        ]], $this->seedBatches($batches));
    }

    #[DataProvider('collectorDemotions')]
    public function test_reruns_keep_the_existing_references_when_their_primary_status_or_placement_changes(string $collectorValue, string $promotedValue, int $promotedOrder): void
    {
        $batch = $this->batch('fr');
        $this->seedBatches([$batch]);
        $printing = $this->printing('fr');
        $placementId = $printing->placements()->sole()->id;
        $collector = $printing->references()->where('is_primary', true)->sole();
        $promoted = $printing->references()->where('type', 'source-identity')->sole();
        $moved = $printing->references()->where('type', 'publisher-number')->sole();
        $this->saveCatalog($collector, ['is_primary' => false, 'value' => $collectorValue]);
        $this->saveCatalog($promoted, ['is_primary' => true, 'value' => $promotedValue, 'sort_order' => $promotedOrder]);
        $this->saveCatalog($moved, ['placement_id' => $placementId]);
        $ids = $printing->references()->orderBy('id')->pluck('id')->all();
        $this->assertCount(4, $ids);

        for ($run = 0; $run < 2; $run++) {
            $this->assertSame(['lorcana' => [
                'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
            ]], $this->seedBatches([$batch]));
            $this->assertSame($ids, $printing->references()->orderBy('id')->pluck('id')->all());
            $currentPrimary = $printing->references()->where('is_primary', true)->sole();
            $this->assertSame($promoted->id, $currentPrimary->id);
            $this->assertSame($promotedValue, $currentPrimary->value);
            $this->assertSame($promotedOrder, $currentPrimary->sort_order);
            $this->assertFalse($collector->fresh()->is_primary);
            $this->assertSame($collectorValue, $collector->fresh()->value);
            $this->assertSame($placementId, $moved->fresh()->placement_id);
        }
    }

    public static function collectorDemotions(): array
    {
        return [
            'original collector value' => ['007a', '007a', 1],
            'edited collector value' => ['N° édité', '007a', 1],
            'both values edited' => ['N° édité', '007a-corrigé', 1],
            'both values edited and the primary reordered' => ['N° édité', '007a-corrigé', 4],
        ];
    }

    public function test_deleting_one_of_two_references_with_the_same_type_and_namespace_recreates_the_correct_reference(): void
    {
        $batch = $this->batch('fr');
        $batch['printings']['synthetic-card-fr']['references'][] = ['type' => 'publisher-number', 'value' => 'catalog-008'];
        $this->seedBatches([$batch]);
        $printing = $this->printing('fr');
        $deleted = $printing->references()->where('value', 'catalog-007')->sole();
        $edited = $printing->references()->where('value', 'catalog-008')->sole();
        $this->saveCatalog($edited, ['value' => 'Nouvelle référence 008']);
        $deleted->delete();

        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
        ]], $this->seedBatches([$batch]));
        $this->assertSame(5, $printing->references()->count());
        $this->assertNotSame($deleted->id, $printing->references()->where('value', 'catalog-007')->sole()->id);
        $this->assertSame($edited->id, $printing->references()->where('value', 'Nouvelle référence 008')->sole()->id);
        $this->assertFalse($printing->references()->where('value', 'catalog-008')->exists());
    }

    public function test_reordered_primary_does_not_prevent_recreating_a_deleted_secondary_reference(): void
    {
        $batch = $this->batch('fr');
        $this->seedBatches([$batch]);
        $printing = $this->printing('fr');
        $primary = $printing->references()->where('is_primary', true)->sole();
        $deleted = $printing->references()->where('type', 'source-finish')->sole();
        $this->assertSame(2, $deleted->sort_order);
        $this->saveCatalog($primary, ['value' => 'N° édité', 'sort_order' => 2]);
        $deleted->delete();
        $ids = $printing->references()->orderBy('id')->pluck('id')->all();
        $this->assertCount(3, $ids);

        for ($run = 0; $run < 2; $run++) {
            $this->assertSame(['lorcana' => [
                'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
            ]], $this->seedBatches([$batch]));
            $this->assertSame(4, $printing->references()->count());
            $restored = $printing->references()->where('type', 'source-finish')->sole();
            $this->assertNotSame($deleted->id, $restored->id);
            $this->assertSame('foil', $restored->value);
            $this->assertSame(2, $restored->sort_order);
            $this->assertFalse($restored->is_primary);
            if ($run === 0) {
                $ids[] = $restored->id;
            }
            $this->assertSame($ids, $printing->references()->orderBy('id')->pluck('id')->all());
            $currentPrimary = $printing->references()->where('is_primary', true)->sole();
            $this->assertSame($primary->id, $currentPrimary->id);
            $this->assertSame('N° édité', $currentPrimary->value);
            $this->assertSame(2, $currentPrimary->sort_order);
        }
    }

    public function test_a_manual_reference_with_rank_zero_does_not_replace_a_deleted_collector_number(): void
    {
        $batch = $this->batch('fr');
        $this->seedBatches([$batch]);
        $printing = $this->printing('fr');
        $collector = $printing->references()->where('is_primary', true)->sole();
        $collector->delete();
        $manual = $this->saveCatalog(new CardReference, [
            'printing_id' => $printing->id, 'type' => 'retailer-number', 'value' => 'Référence manuelle',
        ]);
        $this->assertSame(0, $manual->sort_order);

        $this->seedBatches([$batch]);

        $restored = $printing->references()->where('is_primary', true)->sole();
        $this->assertNotSame($collector->id, $restored->id);
        $this->assertSame('007a', $restored->value);
        $this->assertSame($manual->id, $printing->references()->where('type', 'retailer-number')->sole()->id);
        $this->assertSame(5, $printing->references()->count());
    }

    public function test_missing_back_is_restored_without_replacing_the_front_or_unhiding_the_printing(): void
    {
        $batch = $this->batch('fr');
        $printing = &$batch['printings']['synthetic-card-fr'];
        $printing['faces'] = [
            'front' => ['synthetic-card/main' => $printing['observation']],
            'back' => ['synthetic-card/main' => $printing['observation']],
        ];
        $printing['images']['back'] = 'fr-back';
        unset($printing['observation']);
        $this->seedBatches([$batch]);

        $printed = $this->printing('fr');
        $this->saveCatalog($printed, ['is_visible' => false]);
        $front = $printed->sides()->where('side', 'front')->sole();
        $frontImage = $printed->images()->where('side_id', $front->id)->sole();
        $back = $printed->sides()->where('side', 'back')->sole();
        $backState = $back->states()->sole();
        $printed->images()->where('side_id', $back->id)->sole()->delete();
        $backState->placements()->sole()->delete();
        $backState->delete();
        $back->delete();

        $this->seedBatches([$batch]);

        $restored = $printed->sides()->where('side', 'back')->sole();
        $this->assertNotSame($back->id, $restored->id);
        $this->assertTrue($restored->states()->sole()->is_default);
        $this->assertSame($front->states()->sole()->placements()->sole()->card_part_id, $restored->states()->sole()->placements()->sole()->card_part_id);
        $this->assertSame($frontImage->id, $printed->images()->where('side_id', $front->id)->sole()->id);
        CatalogImages::disk()->assertExists($printed->images()->where('side_id', $restored->id)->sole()->image);
        $this->assertFalse($printed->fresh()->is_visible);
    }

    public function test_visible_variants_in_different_batches_are_repaired_before_they_are_republished(): void
    {
        $batches = [$this->twoSidedBatch('fr'), $this->twoSidedBatch('en')];
        $this->seedBatches($batches);
        $printings = [$this->printing('fr'), $this->printing('en')];
        $frontImageIds = [];
        foreach ($printings as $printing) {
            $this->saveCatalog($printing, ['is_visible' => false]);
        }
        foreach ($printings as $printing) {
            $front = $printing->sides()->where('side', 'front')->sole();
            $frontImageIds[$printing->id] = $printing->images()->where('side_id', $front->id)->sole()->id;
            $back = $printing->sides()->where('side', 'back')->sole();
            $backState = $back->states()->sole();
            $backState->placements()->sole()->delete();
            if ($printing->key === 'real-synthetic-card-fr') {
                $printing->images()->where('side_id', $back->id)->sole()->delete();
                $backState->delete();
                $back->delete();
            }
        }
        foreach ($printings as $printing) {
            $this->saveCatalog($printing, ['is_visible' => true]);
        }

        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 0],
            'en' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 0],
        ]], $this->seedBatches($batches));

        foreach ($printings as $printing) {
            $this->assertTrue($printing->fresh()->is_visible);
            $front = $printing->sides()->where('side', 'front')->sole();
            $back = $printing->sides()->where('side', 'back')->sole();
            $this->assertSame('real-main', $front->states()->sole()->placements()->sole()->part->key);
            $this->assertSame('real-reverse', $back->states()->sole()->placements()->sole()->part->key);
            $this->assertSame($frontImageIds[$printing->id], $printing->images()->where('side_id', $front->id)->sole()->id);
            CatalogImages::disk()->assertExists($printing->images()->where('side_id', $back->id)->sole()->image);
        }
    }

    public function test_late_reserved_key_conflict_precedes_all_creation_events(): void
    {
        $this->seedBatches([$this->batch('en')]);
        $english = $this->printing('en');
        $otherGroup = $this->saveCatalog(new CardVariantGroup, [
            'game_id' => $english->game_id, 'key' => 'manual-group', 'name' => 'Manual',
        ]);
        $this->saveCatalog($english, ['variant_group_id' => $otherGroup->id]);
        DB::connection()->getEventDispatcher()->listen('eloquent.creating: App\\Models\\*', fn () => $this->fail('Preflight must precede all creating events.'));
        $files = CatalogImages::disk()->allFiles();

        try {
            $this->seedBatches([$this->batch('fr'), $this->batch('en')]);
            $this->fail('The reserved key should conflict.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('real-synthetic-card-en', $exception->getMessage());
        }

        $this->assertSame(1, CardPrinting::count());
        $this->assertSame($files, CatalogImages::disk()->allFiles());
    }

    public function test_incompatible_new_members_of_a_shared_group_are_rejected_before_creation(): void
    {
        $french = $this->batch('fr');
        $english = $this->batch('en');
        $english['definitions']['other-card'] = $english['definitions']['synthetic-card'];
        $english['printings']['synthetic-card-en']['card'] = 'other-card';
        $english['printings']['synthetic-card-en']['group'] = 'synthetic-card';
        Card::creating(fn () => $this->fail('An incompatible variant group must be found in preflight.'));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('variant_group_id');
        $this->seedBatches([$french, $english]);
    }

    public function test_colliding_placement_keys_in_a_new_face_are_rejected_before_creation(): void
    {
        $batch = $this->batch('fr');
        $definition = $batch['definitions']['synthetic-card'];
        $batch['definitions'] = [
            'a-b' => [...$definition, 'parts' => ['c' => []]],
            'a' => [...$definition, 'parts' => ['b-c' => []]],
        ];
        $printing = &$batch['printings']['synthetic-card-fr'];
        $printing['card'] = 'a-b';
        $printing['faces'] = ['front' => ['a-b/c' => $printing['observation'], 'a/b-c' => $printing['observation']]];
        unset($printing['observation']);
        Card::creating(fn () => $this->fail('A colliding placement key must be found in preflight.'));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('real-a-b-c');
        $this->seedBatches([$batch]);
    }

    #[DataProvider('invalidAssemblyMembers')]
    public function test_assembly_members_with_the_same_printing_or_variant_group_are_rejected_before_creation(string $otherPrinting): void
    {
        $batch = $this->twoSidedBatch('fr');
        $batch['printings']['other-printing'] = $batch['printings']['synthetic-card-fr'];
        $batch['printings']['other-printing']['source_identity']['finish'] = 'matte';
        $batch['assembly'] = [
            'key' => 'combined-card', 'name' => 'Combined Card', 'profile' => 'custom', 'result' => 'synthetic-card',
            'sources' => $batch['definitions']['synthetic-card']['sources'],
            'members' => [
                'top' => ['synthetic-card-fr', 'front', 'synthetic-card/main'],
                'bottom' => [$otherPrinting, 'back', 'synthetic-card/reverse'],
            ],
        ];
        Card::creating(fn () => $this->fail('An incompatible assembly must be found in preflight.'));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('real-combined-card');
        $this->seedBatches([$batch]);
    }

    public static function invalidAssemblyMembers(): array
    {
        return [
            'same printing' => ['synthetic-card-fr'],
            'distinct printing in the same variant group' => ['other-printing'],
        ];
    }

    public function test_a_media_only_retouch_counts_only_for_its_printing(): void
    {
        $batches = [$this->batch('fr'), $this->batch('en')];
        $this->seedBatches($batches);
        $french = $this->printing('fr');
        $replacement = $this->saveCatalog($french->images()->sole(), [
            'image' => UploadedFile::fake()->image('edited.png', 25, 30),
        ]);
        $files = CatalogImages::disk()->allFiles();

        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
            'en' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 0],
        ]], $this->seedBatches($batches));
        $this->assertSame($replacement->image, $french->images()->sole()->image);
        $this->assertSame($files, CatalogImages::disk()->allFiles());
    }

    public function test_an_edit_of_the_default_sort_order_counts_as_a_preservation(): void
    {
        $batches = [$this->batch('fr')];
        $this->seedBatches($batches);
        $french = $this->printing('fr');
        $this->saveCatalog($french, ['sort_order' => 42]);

        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
        ]], $this->seedBatches($batches));
        $this->assertSame(42, $french->fresh()->sort_order);
    }

    public function test_distinct_printed_trait_labels_do_not_collapse_to_the_same_ascii_key(): void
    {
        $french = $this->batch('fr');
        $english = $this->batch('en');
        $french['printings']['synthetic-card-fr']['rarity'] = 'Épreuve';
        $english['printings']['synthetic-card-en']['rarity'] = 'Epreuve';
        $this->seedBatches([$french, $english]);

        $this->assertSame('Épreuve', $this->printing('fr')->traits()->sole()->term->name);
        $this->assertSame('Epreuve', $this->printing('en')->traits()->sole()->term->name);
    }

    #[DataProvider('sharedRarityEdits')]
    public function test_retouching_a_shared_rarity_counts_as_preservation_for_both_printings(array $edit): void
    {
        $batches = [$this->batch('fr'), $this->batch('en')];
        $batches[0]['printings']['synthetic-card-fr']['rarity'] = 'Rare';
        $batches[1]['printings']['synthetic-card-en']['rarity'] = 'Rare';
        $this->seedBatches($batches);
        $french = $this->printing('fr')->traits()->sole()->term;
        $this->assertSame($french->id, $this->printing('en')->traits()->sole()->term_id);
        $edited = $this->saveCatalog($french, $edit);

        $this->assertSame(['lorcana' => [
            'fr' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
            'en' => ['resolved' => 1, 'created' => 0, 'reused' => 1, 'preserved' => 1],
        ]], $this->seedBatches($batches));
        $this->assertSame($edited->getTranslations('display_name'), $french->fresh()->getTranslations('display_name'));
        $this->assertSame($edited->sort_order, $french->fresh()->sort_order);
    }

    public static function sharedRarityEdits(): array
    {
        return [
            'translation' => [['display_name' => ['fr' => 'Rareté éditée']]],
            'sort order' => [['sort_order' => 42]],
        ];
    }

    public function test_late_write_failure_rolls_back_only_new_media(): void
    {
        $this->seedBatches([$this->batch('en')]);
        $english = $this->printing('en');
        $files = CatalogImages::disk()->allFiles();
        $secondFrench = $this->batch('fr');
        $secondFrench['printings']['synthetic-card-fr-variant'] = $secondFrench['printings']['synthetic-card-fr'];
        unset($secondFrench['printings']['synthetic-card-fr']);
        $secondFrench['printings']['synthetic-card-fr-variant']['source_identity']['finish'] = 'matte';
        CardImage::creating(function (CardImage $image) use ($files): void {
            if ($image->printing->key === 'real-synthetic-card-fr-variant') {
                $this->assertGreaterThan(count($files), count(CatalogImages::disk()->allFiles()));
                throw ValidationException::withMessages(['image' => 'Écriture interrompue.']);
            }
        });

        $this->expectExceptionMessage('Écriture interrompue.');
        try {
            $this->seedBatches([$this->batch('fr'), $secondFrench]);
        } finally {
            $this->assertSame($english->id, CardPrinting::sole()->id);
            $this->assertSame($files, CatalogImages::disk()->allFiles());
        }
    }

    private function batch(string $code): array
    {
        $source = [
            'url' => 'https://example.test/fixture/card', 'organization' => 'Synthetic fixture',
            'kind' => 'observation', 'accessed_on' => '2026-12-01',
        ];
        $name = $code === 'fr' ? 'Carte synthétique' : 'Synthetic card';
        $text = $code === 'fr' ? 'Piochez une carte.' : 'Draw one card.';

        return [
            'parent' => ['lorcana', 'international', 'base-set', $code],
            'definitions' => [
                'synthetic-card' => [
                    'name' => 'Synthetic card', 'reference_language' => 'en',
                    'reference_description' => 'Reference description',
                    'description' => ['fr' => 'Texte de référence', 'en' => 'Reference text'],
                    'sources' => [[...$source, 'scope' => ['field' => 'reference_rules', 'language_code' => 'de']]],
                    'reference_flavor_text' => 'Reference flavor',
                    'flavor_text' => ['fr' => 'Ambiance'],
                    'fields' => ['strength' => 0],
                    'abilities' => [
                        'draw' => ['kind' => 'effect', 'reference_text' => 'Updated reference text.', 'text' => ['fr' => 'Effet traduit']],
                    ],
                ],
            ],
            'printings' => [
                'synthetic-card-'.$code => [
                    'card' => 'synthetic-card', 'name' => $name, 'number' => '007a',
                    'references' => [['type' => 'publisher-number', 'value' => 'catalog-007']],
                    'sources' => [$source], 'images' => ['front' => $code.'-front'],
                    'source_identity' => [
                        'provider' => 'synthetic-provider', 'identifier' => '007a', 'language_code' => $code, 'finish' => 'foil',
                    ],
                    'observation' => ['snapshot' => [
                        'version' => 1,
                        'fields' => [
                            'name' => ['status' => 'known', 'value' => [['language_code' => $code, 'text' => $name]]],
                            'strength' => ['status' => 'known', 'value' => 0],
                            'flavor_text' => ['status' => 'absent'],
                        ],
                        'blocks' => ['status' => 'known', 'value' => [[
                            'kind' => 'effect', 'title' => ['status' => 'absent'],
                            'text' => ['status' => 'known', 'value' => [['language_code' => $code, 'text' => $text]]],
                            'cost' => ['status' => 'absent'], 'value' => ['status' => 'absent'],
                        ]]],
                    ]],
                ],
            ],
        ];
    }

    private function twoSidedBatch(string $code): array
    {
        $batch = $this->batch($code);
        $definition = &$batch['definitions']['synthetic-card'];
        $definition['parts'] = ['main' => ['fields' => ['strength' => 0]], 'reverse' => ['fields' => ['strength' => 1]]];
        $printing = &$batch['printings']['synthetic-card-'.$code];
        $reverse = $printing['observation'];
        $reverse['snapshot']['fields']['strength']['value'] = 1;
        $printing['faces'] = [
            'front' => ['synthetic-card/main' => $printing['observation']],
            'back' => ['synthetic-card/reverse' => $reverse],
        ];
        $printing['images']['back'] = $code.'-back';
        unset($printing['observation']);

        return $batch;
    }

    private function seedBatches(array $batches): array
    {
        return app(CardSeedWriter::class)->seed($batches, 'real-', $this->imageResolver());
    }

    private function imageResolver(): Closure
    {
        return function (?string $asset, string $language): array {
            if ($asset === null) {
                return [];
            }
            $this->assertStringStartsWith($language.'-', $asset);

            return [
                'image' => UploadedFile::fake()->image($asset.'.png', 30, 45),
                'kind' => 'scan', 'role' => 'card-face', 'alt_text' => [$language => 'Synthetic scan'],
                'sources' => [[
                    'url' => 'https://example.test/fixture/'.$asset, 'organization' => 'Synthetic fixture',
                    'kind' => 'observation', 'accessed_on' => '2026-12-01', 'scope' => ['language_code' => 'ja'],
                ]],
            ];
        };
    }

    private function printing(string $code): CardPrinting
    {
        return CardPrinting::where('key', 'real-synthetic-card-'.$code)->sole();
    }
}

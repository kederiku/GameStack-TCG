<?php

namespace Tests\Feature\Cards;

use App\Actions\Cards\CopyCardVariant;
use App\Models\CardAssembly;
use App\Models\CardImage;
use App\Models\CardPrinting;
use App\Models\SeriesImage;
use App\Services\CatalogImages;
use Closure;
use Database\Seeders\ContentLanguagesSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\BuildsCards;
use Tests\Concerns\UsesIsolatedSchema;
use Tests\TestCase;

class CardImagesTest extends TestCase
{
    use BuildsCards;
    use UsesIsolatedSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createIsolatedSchema();
        $this->artisan('migrate', ['--seed' => true, '--seeder' => ContentLanguagesSeeder::class])->assertSuccessful();

        config(['game-images.disk' => 's3']);
        Storage::fake('s3');
        Storage::fake('public');
    }

    public function test_upload_stores_avif_and_the_metadata_for_its_derived_surface(): void
    {
        $printing = $this->printingFixture();
        $state = $printing->sides()->sole()->states()->sole();
        Http::fake();
        $image = $this->upload($printing, [
            'state_id' => $state->id,
            'kind' => 'detail',
            'role' => 'close-up',
            'sort_order' => 3,
            'alt_text' => ['fr' => 'Détail de la carte', 'en' => 'Card detail'],
            'credit' => 'Catalogue team',
            'sources' => [['url' => 'https://example.org/reference', 'kind' => 'observation', 'organization' => 'Archive', 'accessed_on' => '2026-11-30']],
        ])->fresh();

        $this->assertMatchesRegularExpression('/\Acatalog\/[a-f0-9]{8}(?:-[a-f0-9]{4}){3}-[a-f0-9]{12}\/example-printing\.avif\z/', $image->image);
        $contents = CatalogImages::disk()->get($image->image);
        $this->assertIsString($contents);
        $size = getimagesizefromstring($contents);
        $this->assertIsArray($size);
        $this->assertSame([32, 16, 'image/avif'], [$size[0], $size[1], $size['mime']]);
        $this->assertSame($printing->game_id, $image->game_id);
        $this->assertSame($printing->id, $image->printing->id);
        $this->assertNull($image->assembly);
        $this->assertSame($state->side_id, $image->side->id);
        $this->assertSame($state->id, $image->state->id);
        $this->assertSame('detail', $image->kind);
        $this->assertSame('close-up', $image->role);
        $this->assertSame(3, $image->sort_order);
        $this->assertSame('Détail de la carte', $image->getTranslation('alt_text', 'fr'));
        $this->assertSame('Catalogue team', $image->credit);
        $this->assertSame('https://example.org/reference', $image->sources[0]['url']);
        $this->assertSame([], Storage::disk('public')->allFiles());
        Http::assertNothingSent();
    }

    public function test_invalid_uploads_and_forged_paths_leave_the_existing_media_in_place(): void
    {
        $printing = $this->printingFixture();
        $image = $this->upload($printing);
        $path = $image->image;
        foreach ([
            UploadedFile::fake()->image('too-wide.png', 4097, 1),
            UploadedFile::fake()->image('too-tall.png', 1, 4097),
            UploadedFile::fake()->image('too-heavy.png')->size(5121),
            UploadedFile::fake()->image('unsupported.gif'),
            UploadedFile::fake()->createWithContent('not-an-image.png', 'Not an image'),
            'catalog/'.Str::uuid().'/forged.avif',
            null,
        ] as $invalidImage) {
            $this->invalid('image', fn () => $this->saveCatalog($image, ['image' => $invalidImage]));
        }
        $this->invalid('image', fn () => $this->upload($printing, ['image' => $path]));
        $this->invalid('image', fn () => $image->update(['image' => UploadedFile::fake()->image('direct.png')]));
        $this->assertSame($path, $this->saveCatalog($image->fresh(), ['image' => $path])->image);
        $this->assertSame([$path], CatalogImages::disk()->allFiles());
    }

    public function test_media_has_exactly_one_owner_and_its_surface_belongs_to_that_printing(): void
    {
        $printing = $this->printingFixture();
        $other = $this->printing($printing->placements()->sole()->part->card, $printing->catalogEntries()->sole()->edition, 'second');
        $assembly = CardAssembly::create(['game_id' => $printing->game_id, 'type' => 'panorama', 'profile' => 'legend',
            'key' => 'panorama', 'name' => 'Panorama']);
        $side = $printing->sides()->sole();
        $otherSide = $other->sides()->sole();
        $back = $printing->sides()->create(['side' => 'back']);
        $state = $side->states()->sole();
        $otherState = $otherSide->states()->sole();
        $this->invalid('printing_id', fn () => $this->upload($printing, ['printing_id' => null]));
        $this->invalid('printing_id', fn () => $this->upload($printing, ['assembly_id' => $assembly->id]));
        $this->invalid('side_id', fn () => $this->upload($printing, ['side_id' => $otherSide->id]));
        $this->invalid('state_id', fn () => $this->upload($printing, ['state_id' => $otherState->id]));
        $this->invalid('state_id', fn () => $this->upload($printing, ['side_id' => $back->id, 'state_id' => $state->id]));
        $this->invalid('side_id', fn () => $this->upload($printing, [
            'printing_id' => null, 'assembly_id' => $assembly->id, 'side_id' => $side->id,
        ]));
        $this->invalid('state_id', fn () => $this->upload($printing, [
            'printing_id' => null, 'assembly_id' => $assembly->id, 'state_id' => $state->id,
        ]));
        $this->assertSame([], CatalogImages::disk()->allFiles());

        $image = $this->upload($printing, ['side_id' => $side->id, 'state_id' => $state->id]);
        $this->assertNotSame($image->id, $this->upload($printing, ['state_id' => $state->id])->id);
        $assembled = $this->saveCatalog($assembly->images()->make(), [
            'kind' => 'assembled', 'image' => UploadedFile::fake()->image('assembly.png'),
        ])->fresh();
        $this->assertNull($assembled->printing);
        $this->assertSame($assembly->id, $assembled->assembly->id);
        $this->assertNull($assembled->side);
        $this->assertNull($assembled->state);
        $this->invalid('printing_id', fn () => $assembled->update(['printing_id' => $printing->id, 'assembly_id' => null]));

        foreach ([
            ['assembly_id' => $assembly->id],
            ['printing_id' => null, 'state_id' => null, 'side_id' => null],
            ['side_id' => null],
            ['side_id' => $otherSide->id],
            ['state_id' => $otherState->id],
        ] as $invalid) {
            try {
                DB::transaction(fn () => DB::table('card_images')->where('id', $image->id)->update($invalid));
                $this->fail('The database must reject ownership and surface mismatches.');
            } catch (QueryException $exception) {
                $this->assertContains($exception->getCode(), ['23503', '23514']);
            }
        }
    }

    public function test_a_language_used_only_in_an_alternative_text_cannot_be_deleted(): void
    {
        $language = $this->language('ja', 'Japanese');
        $image = $this->upload($this->printingFixture(), ['alt_text' => ['ja' => 'カードの画像']]);
        $this->invalid('record', fn () => $language->delete());
        $image->forgetTranslation('alt_text', 'ja')->save();
        $this->assertTrue($language->delete());
    }

    public function test_image_state_patches_derive_the_side_and_validate_explicit_constraints(): void
    {
        $printing = $this->printingFixture();
        $front = $printing->sides()->sole()->states()->sole();
        $back = $printing->sides()->create(['side' => 'back'])->states()->create(['key' => 'standard', 'is_default' => true]);
        $other = $this->printing($printing->placements()->sole()->part->card, $printing->catalogEntries()->sole()->edition, 'other');
        $foreign = $other->sides()->sole()->states()->sole();
        $image = $this->upload($printing, ['state_id' => $front->id]);
        $path = $image->image;
        $printing->update(['is_visible' => true]);

        $this->invalid('state_id', fn () => $this->saveCatalog($image, ['state_id' => $back->id, 'side_id' => $front->side_id]));
        $this->invalid('state_id', fn () => $image->update(['state_id' => $back->id, 'side_id' => $front->side_id]));
        $image = $this->saveCatalog($image, ['state_id' => $back->id]);
        $this->assertSame($back->id, $image->fresh()->state_id);
        $this->assertSame($back->side_id, $image->fresh()->side_id);

        $this->assertTrue($image->update(['credit' => 'Catalogue team']));
        $this->assertSame($back->id, $image->fresh()->state_id);
        $this->assertSame($back->side_id, $image->fresh()->side_id);
        $this->invalid('state_id', fn () => $image->update(['state_id' => $foreign->id]));
        $this->assertSame($back->id, $image->fresh()->state_id);
        $this->assertSame($back->side_id, $image->fresh()->side_id);
        $this->assertTrue($image->update(['state_id' => $front->id]));
        $this->assertSame($front->id, $image->fresh()->state_id);
        $this->assertSame($front->side_id, $image->fresh()->side_id);

        $image = $this->saveCatalog($image, ['state_id' => null]);
        $this->assertNull($image->fresh()->state_id);
        $this->assertSame($front->side_id, $image->fresh()->side_id);
        $image->state_id = $back->id;
        $this->assertTrue($image->save());
        $this->assertSame($back->id, $image->fresh()->state_id);
        $this->assertSame($back->side_id, $image->fresh()->side_id);
        $this->assertSame($path, $image->fresh()->image);
        $this->assertSame([$path], CatalogImages::disk()->allFiles());
    }

    public static function imageArrayPatchEntrypoints(): array
    {
        return [
            'fill and save' => [fn (CardImage $image, array $data) => $image->fill($data)->save()],
            'update or fail' => [fn (CardImage $image, array $data) => $image->updateOrFail($data)],
            'quiet update' => [fn (CardImage $image, array $data) => $image->updateQuietly($data)],
            'query update or create' => [fn (CardImage $image, array $data) => CardImage::query()->updateOrCreate(['id' => $image->id], $data)],
            'related update or create' => [fn (CardImage $image, array $data) => $image->printing->images()->updateOrCreate(['id' => $image->id], $data)],
        ];
    }

    #[DataProvider('imageArrayPatchEntrypoints')]
    public function test_explicit_surface_fields_survive_array_writes(Closure $write): void
    {
        $printing = $this->printingFixture();
        $front = $printing->sides()->sole()->states()->sole();
        $back = $printing->sides()->create(['side' => 'back'])->states()->create(['key' => 'standard', 'is_default' => true]);
        $image = $this->upload($printing, ['state_id' => $front->id]);

        $this->invalid('state_id', fn () => $write($image, ['state_id' => $back->id, 'side_id' => $front->side_id]));
        $this->assertSame($front->id, $image->fresh()->state_id);
        $this->assertSame($front->side_id, $image->fresh()->side_id);

        $write($image, ['side_id' => $front->side_id, 'credit' => 'Initial credit']);
        $write($image, ['state_id' => $back->id]);
        $write($image, ['credit' => 'Updated credit']);
        $current = $image->fresh();
        $this->assertSame($back->id, $current->state_id);
        $this->assertSame($back->side_id, $current->side_id);
        $this->assertSame('Updated credit', $current->credit);
        $this->assertSame($image->image, $current->image);
    }

    public function test_saved_array_inputs_do_not_reappear_in_a_later_metadata_patch(): void
    {
        $printing = $this->printingFixture();
        $front = $printing->sides()->sole()->states()->sole();
        $back = $printing->sides()->create(['side' => 'back'])->states()->create(['key' => 'standard', 'is_default' => true]);
        $image = $this->upload($printing, ['state_id' => $front->id, 'side_id' => $front->side_id]);
        $image = $this->saveCatalog($image, ['state_id' => $front->id, 'side_id' => $front->side_id, 'credit' => 'Catalogue']);
        $this->assertTrue($image->fresh()->update(['state_id' => $back->id]));

        $this->assertTrue($image->fill(['credit' => 'Stale editor'])->save());
        $this->assertSame($back->id, $image->fresh()->state_id);
        $this->assertSame($back->side_id, $image->fresh()->side_id);

        $this->assertTrue($image->fill(['state_id' => $back->id, 'side_id' => $back->side_id])->save());
        $this->assertTrue($image->fresh()->update(['state_id' => $front->id]));
        $this->assertTrue($image->updateOrFail(['credit' => 'Another edit']));
        $this->assertSame($front->id, $image->fresh()->state_id);
        $this->assertSame($front->side_id, $image->fresh()->side_id);

        $image->fill(['state_id' => $front->id, 'side_id' => $front->side_id])->refresh();
        $this->assertTrue($image->fresh()->update(['state_id' => $back->id]));
        $this->assertTrue($image->update(['credit' => 'After refresh']));
        $this->assertSame($back->id, $image->fresh()->state_id);
        $this->assertSame($back->side_id, $image->fresh()->side_id);
    }

    public function test_a_cancelled_metadata_save_does_not_resubmit_the_surface(): void
    {
        $printing = $this->printingFixture();
        $front = $printing->sides()->sole()->states()->sole();
        $back = $printing->sides()->create(['side' => 'back'])->states()->create(['key' => 'standard', 'is_default' => true]);
        $image = $this->upload($printing, ['state_id' => $front->id]);
        $cancel = true;
        CardImage::saving(function () use (&$cancel): bool {
            return ! $cancel;
        });

        $this->assertFalse($image->update(['credit' => 'Cancelled']));
        $cancel = false;
        $this->assertTrue($image->fresh()->update(['state_id' => $back->id]));
        $this->assertTrue($image->update(['credit' => 'Retried']));
        $this->assertSame($back->id, $image->fresh()->state_id);
        $this->assertSame($back->side_id, $image->fresh()->side_id);
        $this->assertSame('Retried', $image->fresh()->credit);
    }

    public function test_a_language_used_only_in_an_image_source_cannot_be_deleted(): void
    {
        $language = $this->language('ja', 'Japanese');
        $image = $this->upload($this->printingFixture(), ['sources' => [[
            'url' => 'https://example.org/reference', 'kind' => 'observation', 'organization' => 'Archive', 'accessed_on' => '2026-11-30',
            'scope' => ['language_id' => $language->id],
        ]]]);
        $this->invalid('record', fn () => $language->delete());
        $image->update(['sources' => []]);
        $this->assertTrue($language->delete());
    }

    public function test_the_fiftieth_image_can_be_edited_and_another_upload_is_rejected(): void
    {
        $printing = $this->printingFixture();
        $first = $this->upload($printing);
        DB::table('card_images')->insert(array_fill(0, 48, [
            'game_id' => $printing->game_id, 'printing_id' => $printing->id, 'image' => $first->image,
        ]));

        $last = $this->upload($printing);
        $this->assertTrue($last->update(['credit' => 'Catalogue team']));
        $this->invalid('printing_id', fn () => $this->upload($printing));
        $this->assertSame(50, $printing->images()->count());
        $this->assertEqualsCanonicalizing([$first->image, $last->image], CatalogImages::disk()->allFiles());
        $first->delete();
        CatalogImages::disk()->assertExists($first->image);
    }

    public function test_variant_copy_does_not_clone_images(): void
    {
        $source = $this->printingFixture();
        $image = $this->upload($source);
        $copy = app(CopyCardVariant::class)->handle($source, ['key' => 'variant']);

        $this->assertSame($image->id, $source->images()->sole()->id);
        $this->assertFalse($copy->images()->exists());
        $this->assertSame([$image->image], CatalogImages::disk()->allFiles());
    }

    public function test_image_replacement_rolls_back_and_shared_paths_are_only_removed_after_the_last_commit(): void
    {
        $printing = $this->printingFixture();
        $image = $this->upload($printing);
        $oldPath = $image->image;

        DB::beginTransaction();
        try {
            $rolledBackPath = $this->saveCatalog($image, ['image' => UploadedFile::fake()->image('rollback.png')])->image;
            CatalogImages::disk()->assertExists([$oldPath, $rolledBackPath]);
        } finally {
            DB::rollBack();
        }

        $this->assertSame($oldPath, $image->fresh()->image);
        $this->assertTrue(CatalogImages::disk()->exists($oldPath));
        $this->assertFalse(CatalogImages::disk()->exists($rolledBackPath));

        $series = $this->series($this->catalog());
        $edition = $this->edition($this->expansion($series->catalog));
        // The normal write pipeline only accepts uploads or this row's own current path.
        $localization = SeriesImage::findOrFail(DB::table('series_images')->insertGetId([
            'series_id' => $series->id, 'language_id' => $this->language()->id, 'image' => $oldPath,
        ]));
        DB::table('expansion_editions')->where('id', $edition->id)->update(['image' => $oldPath]);
        $image = $this->saveCatalog($image, ['image' => UploadedFile::fake()->image('replacement.png')]);
        CatalogImages::disk()->assertExists([$oldPath, $image->image]);
        $localization->delete();
        CatalogImages::disk()->assertExists($oldPath);
        $this->saveCatalog($edition, ['image' => null]);
        CatalogImages::disk()->assertMissing($oldPath);

        DB::table('expansion_editions')->where('id', $edition->id)->update(['image' => $image->image]);
        $edition->delete();
        CatalogImages::disk()->assertExists($image->image);
        DB::transaction(function () use ($image): void {
            $this->assertTrue($image->delete());
            CatalogImages::disk()->assertExists($image->image);
        });
        CatalogImages::disk()->assertMissing($image->image);
    }

    private function printingFixture(): CardPrinting
    {
        $card = $this->cardDefinition();

        return $this->printing($card, $this->edition($this->expansion($this->catalog($card->game))));
    }

    /** @param array<string, mixed> $data */
    private function upload(CardPrinting $printing, array $data = []): CardImage
    {
        return $this->saveCatalog(new CardImage, $data + [
            'printing_id' => $printing->id, 'image' => UploadedFile::fake()->image('card.png', 32, 16),
        ]);
    }

    private function invalid(string $field, Closure $write): void
    {
        try {
            $write();
            $this->fail("Expected validation for $field.");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }
    }
}

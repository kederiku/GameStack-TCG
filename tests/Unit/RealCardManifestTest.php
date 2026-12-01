<?php

namespace Tests\Unit;

use Database\Seeders\Cards\CardSeedData;
use Database\Seeders\Cards\RealCardManifest;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class RealCardManifestTest extends TestCase
{
    private const PRINTING = 'batches.0.printings.synthetic-card-ja';

    public function test_rejects_duplicate_physical_identity_even_when_keys_differ(): void
    {
        $manifest = $this->manifest();
        $duplicate = $manifest['batches'][0]['printings']['synthetic-card-ja'];
        $duplicate['card'] = 'synthetic-card';
        $duplicate['source_identity']['language_code'] = 'JA';
        $manifest['batches'][0]['printings']['another-key'] = $duplicate;
        $manifest['coverage']['lorcana']['ja']['count'] = 2;

        $this->assertInvalid('batches.0.printings.another-key.source_identity', $manifest, ['lorcana' => 2]);
    }

    public function test_rejects_missing_face_asset_and_incomplete_coverage(): void
    {
        $manifest = $this->manifest();
        $printing = &$manifest['batches'][0]['printings']['synthetic-card-ja'];
        $observation = $printing['observation'];
        $printing['faces'] = ['front' => ['synthetic-card/main' => $observation], 'back' => ['synthetic-card/main' => $observation]];
        unset($printing['observation']);
        $manifest['coverage']['lorcana']['ja']['count'] = 2;

        $this->assertInvalid(self::PRINTING.'.images.back', $manifest);
        $this->assertInvalid('coverage.lorcana.ja.count', $manifest);
        $printing['images']['back'] = 'missing-asset';
        $this->assertInvalid(self::PRINTING.'.images.back', $manifest);
    }

    public function test_preserves_zero_unicode_and_printed_language(): void
    {
        $manifest = $this->manifest();
        RealCardManifest::validate($manifest, ['lorcana' => 1]);
        $printing = $manifest['batches'][0]['printings']['synthetic-card-ja'];
        $snapshot = $printing['observation']['snapshot'];
        $resolved = CardSeedData::snapshot($snapshot, ['fr' => 5, 'ja' => 9]);

        $this->assertSame(0, $resolved['fields']['strength']['value']);
        $this->assertSame([['kind' => 'resource', 'symbol' => 'インク', 'quantity' => '0']], $resolved['fields']['cost']['value']);
        $this->assertSame([['language_id' => 9, 'text' => '架空のカード']], $resolved['fields']['name']['value']);
        $this->assertSame(['status' => 'absent'], $resolved['fields']['flavor_text']);
        $this->assertSame(['status' => 'absent'], $resolved['blocks']);

        $source = $printing['sources'][0];
        $sources = CardSeedData::sources([[
            ...$source, 'scope' => ['field' => 'name', 'language_code' => 'JA'],
        ], $source], ['fr' => 5, 'ja' => 9], 'fr');

        $this->assertSame(['field' => 'name', 'language_id' => 9], $sources[0]['scope']);
        $this->assertSame(['language_id' => 5], $sources[1]['scope']);

        $snapshot['fields']['name']['value'][0]['language_code'] = 'fr';
        $manifest['batches'][0]['printings']['synthetic-card-ja']['observation']['snapshot'] = $snapshot;
        $this->assertInvalid(self::PRINTING.'.observation.snapshot.fields.name.value.0.language_code', $manifest);

        $snapshot['fields']['name']['value'][0]['language_code'] = 'ko';
        try {
            CardSeedData::snapshot($snapshot, ['fr' => 5, 'ja' => 9]);
            $this->fail('The snapshot resolver accepted an unknown language.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('snapshot.fields.name.value.0.language_code', $exception->errors());
        }

        $this->expectException(ValidationException::class);
        CardSeedData::sources([[...$source, 'scope' => ['language_code' => 'ko']]], ['fr' => 5, 'ja' => 9], 'fr');
    }

    public function test_language_code_matching_preserves_script_distinctions(): void
    {
        $manifest = $this->manifest();
        $template = $manifest['batches'][0];
        $source = $manifest['coverage']['lorcana']['ja'];
        $manifest['batches'] = [];
        unset($manifest['coverage']['lorcana']['ja']);
        foreach (['zh-HANS' => '简体字', 'ZH-hant' => '繁體字'] as $language => $text) {
            $key = 'synthetic-card-'.strtolower($language);
            $printing = $template['printings']['synthetic-card-ja'];
            $printing['card'] = 'synthetic-card';
            $printing['source_identity']['language_code'] = $language;
            $printing['observation']['snapshot']['fields']['name']['value'] = [['language_code' => $language, 'text' => $text]];
            $batch = $template;
            $batch['parent'][3] = $language;
            $batch['printings'] = [$key => $printing];
            $manifest['batches'][] = $batch;
        }
        $manifest['coverage']['lorcana']['zh-Hans'] = $source;
        $manifest['coverage']['lorcana']['zh-Hant'] = $source;

        RealCardManifest::validate($manifest, ['lorcana' => 2]);
        $languageIds = ['ZH-hans' => 10, 'zh-Hant' => 11];
        $sources = CardSeedData::sources([
            [...$source['sources'][0], 'scope' => ['language_code' => 'zh-HANS']],
            [...$source['sources'][0], 'scope' => ['language_code' => 'ZH-hant']],
        ], $languageIds, 'zh-Hans');

        $this->assertSame(['language_id' => 10], $sources[0]['scope']);
        $this->assertSame(['language_id' => 11], $sources[1]['scope']);
    }

    public function test_validates_known_observations_and_absence_against_the_game_profile(): void
    {
        $manifest = $this->manifest();
        $snapshot = &$manifest['batches'][0]['printings']['synthetic-card-ja']['observation']['snapshot'];
        $snapshot['fields']['strength']['value'] = '0';
        $snapshot['fields']['cost']['value'][0]['quantity'] = 0;
        $snapshot['fields']['flavor_text']['value'] = 'Conflicting absence';
        $snapshot['fields']['subtitle'] = ['status' => 'unknown'];
        $snapshot['blocks'] = ['status' => 'known', 'value' => [[
            'kind' => 'effect',
            'title' => ['status' => 'absent'],
            'text' => ['status' => 'known', 'value' => [['language_code' => 'ja', 'text' => '架空の効果']]],
            'cost' => ['status' => 'absent'],
            'value' => ['status' => 'known', 'value' => '0'],
        ]]];

        $path = self::PRINTING.'.observation.snapshot';
        $this->assertInvalid("$path.fields.strength.value", $manifest);
        $this->assertInvalid("$path.fields.cost.value.0.quantity", $manifest);
        $this->assertInvalid("$path.fields.flavor_text", $manifest);
        $this->assertInvalid("$path.fields.subtitle.status", $manifest);

        $snapshot['fields']['strength']['value'] = 0;
        $snapshot['fields']['cost']['value'][0]['quantity'] = '0';
        unset($snapshot['fields']['flavor_text']['value'], $snapshot['fields']['subtitle']);
        RealCardManifest::validate($manifest, ['lorcana' => 1]);

        $blocks = CardSeedData::snapshot($snapshot, ['ja' => 9])['blocks'];
        $this->assertSame([['language_id' => 9, 'text' => '架空の効果']], $blocks['value'][0]['text']['value']);
        $this->assertSame(['status' => 'absent'], $blocks['value'][0]['cost']);
    }

    public function test_rejects_invalid_media_metadata(): void
    {
        $manifest = $this->manifest();
        $media = &$manifest['media']['synthetic-front'];
        $media['sha256'] = 'missing';
        $media['bytes'] = 5 * 1024 * 1024 + 1;
        $media['height'] = 4097;
        $media['url'] = 'file:///tmp/fixture.png';

        foreach (['sha256', 'bytes', 'height', 'url'] as $field) {
            $this->assertInvalid("media.synthetic-front.$field", $manifest);
        }
    }

    public function test_rejects_changed_reference_content_for_a_reused_definition(): void
    {
        $manifest = $this->manifest();
        $secondBatch = $manifest['batches'][0];
        $secondBatch['definitions']['synthetic-card']['fields']['strength'] = 5;
        $secondBatch['printings']['synthetic-card-ja']['card'] = 'synthetic-card';
        $secondBatch['printings']['synthetic-card-ja']['source_identity']['illustration'] = 'alternate';
        $secondBatch['printings']['synthetic-card-ja-alternate'] = $secondBatch['printings']['synthetic-card-ja'];
        unset($secondBatch['printings']['synthetic-card-ja']);
        $manifest['batches'][] = $secondBatch;
        $manifest['coverage']['lorcana']['ja']['count'] = 2;

        $this->assertInvalid('batches.1.definitions.synthetic-card', $manifest, ['lorcana' => 2]);
    }

    public function test_rejects_an_unexpected_game_or_printing_total(): void
    {
        $this->assertInvalid('batches.0.parent.0', $this->manifest(), ['pokemon' => 1]);
        $this->assertInvalid('coverage.lorcana', $this->manifest(), ['lorcana' => 2]);
    }

    public function test_validates_a_mechanical_family_between_definitions_in_the_batch(): void
    {
        $manifest = $this->manifest();
        $batch = &$manifest['batches'][0];
        $batch['definitions']['synthetic-variant'] = [
            ...$batch['definitions']['synthetic-card'],
            'name' => 'Synthetic mechanical variant',
        ];
        $batch['families'] = [['synthetic-card', 'synthetic-variant']];

        RealCardManifest::validate($manifest, ['lorcana' => 1]);

        $batch['families'][0][1] = 'missing-definition';
        $this->assertInvalid('batches.0.families.0', $manifest);
    }

    #[DataProvider('blankContainers')]
    public function test_rejects_blank_strings_instead_of_array_containers(string $path, string $value): void
    {
        $manifest = $this->manifest();
        data_set($manifest, $path, $value);
        $this->assertInvalid($path, $manifest);
    }

    public static function blankContainers(): iterable
    {
        yield 'printing images' => [self::PRINTING.'.images', ''];
        yield 'definition abilities' => ['batches.0.definitions.synthetic-card.abilities', " \t"];
        yield 'nested source scope' => [self::PRINTING.'.sources.0.scope', ' '];
    }

    #[TestWith([false])]
    #[TestWith([true])]
    public function test_requires_explicit_observations_for_documented_subtitle_and_flavor_text(bool $multipart): void
    {
        $manifest = $this->manifest();
        $definition = &$manifest['batches'][0]['definitions']['synthetic-card'];
        $definition['subtitle'] = 'Reference subtitle';
        if ($multipart) {
            $definition['parts']['main'] = [
                'fields' => $definition['fields'],
                'reference_flavor_text' => 'Current reference flavor',
            ];
            unset($definition['fields']);
        } else {
            $definition['reference_flavor_text'] = 'Current reference flavor';
        }
        $fields = &$manifest['batches'][0]['printings']['synthetic-card-ja']['observation']['snapshot']['fields'];
        unset($fields['flavor_text']);

        $path = self::PRINTING.'.observation.snapshot.fields';
        $this->assertInvalid("$path.subtitle", $manifest);
        $this->assertInvalid("$path.flavor_text", $manifest);

        $fields['subtitle'] = ['status' => 'absent'];
        $fields['flavor_text'] = [
            'status' => 'known',
            'value' => [['language_code' => 'ja', 'text' => '以前のフレーバー']],
        ];
        RealCardManifest::validate($manifest, ['lorcana' => 1]);
    }

    public function test_rejects_malformed_snapshot_containers_with_their_paths(): void
    {
        $manifest = $this->manifest();
        $snapshot = &$manifest['batches'][0]['printings']['synthetic-card-ja']['observation']['snapshot'];
        $snapshot['fields'] = 'malformed';
        $this->assertInvalid(self::PRINTING.'.observation.snapshot.fields', $manifest);
    }

    public function test_rejects_local_database_identifiers_in_portable_data(): void
    {
        $manifest = $this->manifest();
        $manifest['batches'][0]['printings']['synthetic-card-ja']['printing_id'] = 1;
        $this->assertInvalid(self::PRINTING.'.printing_id', $manifest);
    }

    public function test_uses_explicit_local_language_ids_only_when_present_in_the_language_index(): void
    {
        $source = $this->manifest()['media']['synthetic-front']['sources'][0];
        $languageIds = ['fr' => 5, 'ja' => 9];
        $resolved = CardSeedData::sources([[...$source, 'scope' => ['language_id' => 9]]], $languageIds, 'fr');
        $this->assertSame(['language_id' => 9], $resolved[0]['scope']);

        $this->expectException(ValidationException::class);
        CardSeedData::sources([[...$source, 'scope' => ['language_id' => 99]]], $languageIds, 'fr');
    }

    private function manifest(): array
    {
        return require __DIR__.'/../Fixtures/Cards/real-seed/synthetic-manifest.php';
    }

    private function assertInvalid(string $path, array $manifest, array $expected = ['lorcana' => 1]): void
    {
        try {
            RealCardManifest::validate($manifest, $expected);
            $this->fail("Expected a manifest validation error at [$path].");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($path, $exception->errors(), json_encode($exception->errors(), JSON_UNESCAPED_UNICODE));
        }
    }
}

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

    public function test_real_manifest_has_fifty_physical_printings_for_each_catalogue_game(): void
    {
        $this->assertFileExists(database_path('seeders/data/cards-real.php'));
        $manifest = RealCardManifest::load();
        $counts = array_fill_keys([
            'altered', 'cyberpunk', 'final-fantasy-tcg', 'flesh-and-blood', 'lorcana', 'magic',
            'naruto-mythos', 'one-piece', 'pokemon', 'riftbound', 'star-wars-unlimited', 'yu-gi-oh',
        ], 50);

        RealCardManifest::validate($manifest, $counts);

        $printings = collect($manifest['batches'])->flatMap(fn ($batch) => array_keys($batch['printings']));
        $this->assertCount(600, $printings);
        $this->assertCount(600, $printings->unique());
        $this->assertFalse($printings->contains(fn (string $key) => str_starts_with($key, 'demo-')));
        $this->assertCount(602, $manifest['media']);
        $assets = collect($manifest['batches'])->flatMap(fn ($batch) => collect($batch['printings'])->flatMap(fn ($printing) => array_values($printing['images'])));
        $this->assertEqualsCanonicalizing(array_keys($manifest['media']), $assets->all());
        $includedLanguages = collect($manifest['coverage'])->flatMap(fn ($coverage) => array_keys(array_filter($coverage, fn ($entry) => $entry['status'] === 'included')));
        $this->assertEqualsCanonicalizing([
            'de', 'en', 'es', 'es-419', 'fr', 'id', 'it', 'ja', 'ko', 'nl', 'pl', 'pt', 'ru', 'th', 'zh-Hans', 'zh-Hant',
        ], $includedLanguages->unique()->values()->all());
    }

    #[DataProvider('verifiedPrintings')]
    public function test_source_verified_identity_and_printed_name(string $key, string $language, string $number, string $name, ?string $denominator, ?string $artist): void
    {
        $printing = $this->realPrinting($key);
        $snapshot = $printing['observation']['snapshot'] ?? reset($printing['faces']['front'])['snapshot'];

        $this->assertSame($number, $printing['number']);
        $this->assertSame($denominator, $printing['denominator'] ?? null);
        $this->assertSame($artist, $printing['artist'] ?? null);
        $this->assertSame([['language_code' => $language, 'text' => $name]], $snapshot['fields']['name']['value']);
    }

    public static function verifiedPrintings(): iterable
    {
        yield 'Altered' => ['altered-alt-core-b-ax-04-c-fr', 'fr', 'BTG-010-C-FR', 'Élémentaire de Kélon', null, 'Zero Wen'];
        yield 'Cyberpunk' => ['cyberpunk-a0c8883d-7b8b-4b1f-bb6b-8f4c762f3fdd', 'fr', '034', 'Au Bord du Gouffre', null, 'Roberto Ricci'];
        yield 'Final Fantasy' => ['final-fantasy-tcg-opus-i-fr-9c1a83da', 'fr', '1-095R', 'Enna Kros', null, 'Tetsuya Nomura / Yasuhisa Izumisawa'];
        yield 'Flesh and Blood' => ['flesh-and-blood-bright-lights-en-evo013-rf', 'en', 'EVO013', 'Adaptive Plating', null, 'Carlos Cruchaga'];
        yield 'Lorcana' => ['lorcana-first-chapter-fr-208', 'fr', '208', 'Mickey Mouse', '204', 'Cam Kendell'];
        yield 'Magic' => ['magic-international-innistrad-en-11bf83bb-c95b-4b4f-9a56-ce7a1816307a', 'en', '51a', 'Delver of Secrets', '264', 'Nils Hamm'];
        yield 'Naruto' => ['naruto-mythos-international-konoha-shido-promos-es-nm-s1e0-m133v1', 'es', '133/130 V', 'Naruto Uzumaki', null, null];
        yield 'ONE PIECE' => ['one-piece-japanese-emperors-in-the-new-world-ja-op09-001', 'ja', 'OP09-001', 'シャンクス', null, null];
        yield 'Pokémon' => ['pokemon-international-obsidian-flames-fr-tcgdex-sv03-080', 'fr', '080', 'Mélo', '197', 'kurumitsu'];
        yield 'Riftbound' => ['riftbound-019cfc3b-03d1-7eb9-b5d5-588deb7bd4a7', 'en', '007a', 'Fury Rune', '298', 'Fairfoul'];
        yield 'Star Wars' => ['star-wars-unlimited-spark-of-rebellion-en-sor-317', 'en', '317', 'Luke Skywalker', null, 'Eric Hibbeler'];
        yield 'Yu-Gi-Oh!' => ['yu-gi-oh-tcg-darkwing-blast-en-450252', 'en', 'DABL-EN097', 'Amazoness Augusta', null, null];
    }

    public function test_zero_retreat_and_costless_attack_remain_recorded(): void
    {
        $snapshot = $this->realPrinting('pokemon-international-obsidian-flames-fr-tcgdex-sv03-080')['observation']['snapshot'];

        $this->assertSame(['status' => 'known', 'value' => 0], $snapshot['fields']['retreat']);
        $this->assertSame(['status' => 'absent'], $snapshot['blocks']['value'][0]['cost']);
    }

    public function test_altered_common_and_rare_are_distinct_rules_in_the_same_family(): void
    {
        $commonKey = 'altered-alt-core-b-ax-04-c-fr';
        $batch = $this->realBatch($commonKey);
        $common = $batch['printings'][$commonKey];
        $rare = $batch['printings']['altered-alt-core-b-ax-04-r1-fr'];
        $commonText = $common['observation']['snapshot']['blocks']['value'][0]['text']['value'][0]['text'];
        $rareText = $rare['observation']['snapshot']['blocks']['value'][0]['text']['value'][0]['text'];

        $this->assertNotSame($common['card'], $rare['card']);
        $this->assertContains([$common['card'], $rare['card']], $batch['families']);
        $this->assertSame('{H} Mettez une carte de votre main en Réserve.', $commonText);
        $this->assertSame('{H} Vous pouvez mettre une carte de votre main en Réserve.', $rareText);
    }

    public function test_flesh_and_blood_foil_treatments_share_rules_and_keep_distinct_physical_identities(): void
    {
        $rainbow = $this->realPrinting('flesh-and-blood-bright-lights-fr-fr-evo013-rf');
        $cold = $this->realPrinting('flesh-and-blood-bright-lights-fr-fr-evo013-cf');

        $this->assertSame($rainbow['card'], $cold['card']);
        $this->assertSame('EVO013', $rainbow['number']);
        $this->assertSame('EVO013', $cold['number']);
        $this->assertSame('rainbow-foil', $rainbow['source_identity']['finish']);
        $this->assertSame('cold-foil', $cold['source_identity']['finish']);
        $this->assertNotSame($rainbow['images']['front'], $cold['images']['front']);
    }

    public function test_innistrad_delver_has_two_faces_in_one_printing(): void
    {
        $printing = $this->realPrinting('magic-international-innistrad-en-11bf83bb-c95b-4b4f-9a56-ce7a1816307a');
        $back = reset($printing['faces']['back'])['snapshot'];

        $this->assertSame(['front', 'back'], array_keys($printing['images']));
        $this->assertNotSame($printing['images']['front'], $printing['images']['back']);
        $this->assertSame([['language_code' => 'en', 'text' => 'Insectile Aberration']], $back['fields']['name']['value']);
    }

    public function test_lorcana_enchanted_printings_have_the_documented_foil(): void
    {
        foreach (['lorcana-first-chapter-fr-208', 'lorcana-first-chapter-fr-214'] as $key) {
            $printing = $this->realPrinting($key);

            $this->assertSame('Enchantée', $printing['rarity']);
            $this->assertSame('foil', $printing['source_identity']['finish']);
        }
    }

    public function test_disintegrate_preserves_printed_text_and_the_published_erratum(): void
    {
        $key = 'riftbound-019cfc3b-03d6-770c-81ea-66665e61cb0d';
        $batch = $this->realBatch($key);
        $printing = $batch['printings'][$key];
        $definition = $batch['definitions'][$printing['card']];
        $printed = $printing['observation']['snapshot']['blocks']['value'][1]['text']['value'][0]['text'];

        $this->assertSame('Deal 3 to a unit at a battlefield. If this kills it, draw 1.', $printed);
        $this->assertContains('Deal 3 to a unit at a battlefield. If this kills it, do this: draw 1.', array_column($definition['abilities'], 'reference_text'));
        $this->assertContains('https://playriftbound.com/en-us/news/rules-and-releases/riftbound-origins-card-errata/', array_column($definition['sources'], 'url'));
    }

    public function test_cyberpunk_printed_color_and_sell_tag_survive_independently_of_faction(): void
    {
        $key = 'cyberpunk-1c3de235-c8a3-4d05-8f8a-7e9c12b799b2';
        $batch = $this->realBatch($key);
        $printing = $batch['printings'][$key];
        $reference = $batch['definitions'][$printing['card']]['fields'];
        $printed = $printing['observation']['snapshot']['fields'];

        $this->assertSame(['Red'], $reference['colors']);
        $this->assertSame(['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => 'Red']]], $printed['colors']);
        $this->assertTrue($reference['sell_tag']);
        $this->assertSame(['status' => 'known', 'value' => true], $printed['sell_tag']);
        $this->assertSame(['status' => 'known', 'value' => false], $this->realPrinting('cyberpunk-756f3e53-9ff3-4c01-9f33-bb27a1cd5957')['observation']['snapshot']['fields']['sell_tag']);
        $this->assertArrayNotHasKey('factions', $reference);
    }

    public function test_final_fantasy_uses_the_ex_burst_label_read_on_every_affected_face(): void
    {
        $printingKeys = [
            'fr-4a0616ef', 'fr-1b193ea4', 'fr-30a32f48', 'fr-8d1ac61c',
            'en-4a0616ef', 'en-1b193ea4', 'en-30a32f48', 'en-8d1ac61c',
            'de-1b193ea4', 'it-4a0616ef',
        ];
        foreach ($printingKeys as $suffix) {
            $key = 'final-fantasy-tcg-opus-i-'.$suffix;
            $batch = $this->realBatch($key);
            $printing = $batch['printings'][$key];
            $block = $printing['observation']['snapshot']['blocks']['value'][0];
            $this->assertStringStartsWith('EX BURST ', $block['text']['value'][0]['text'], $key);
            $this->assertStringStartsWith('EX BURST ', $batch['definitions'][$printing['card']]['abilities']['text-1']['reference_text'], $printing['card']);
        }
    }

    public function test_galactic_ambition_only_records_the_ability_it_prints(): void
    {
        $key = 'star-wars-unlimited-spark-of-rebellion-en-40';
        $batch = $this->realBatch($key);
        $printing = $batch['printings'][$key];
        $expected = 'Play a non-[Heroism] unit from your hand for free. Deal damage to your base equal to its cost.';
        $blocks = $printing['observation']['snapshot']['blocks']['value'];

        $this->assertSame([$expected], array_map(fn ($block) => $block['text']['value'][0]['text'], $blocks));
        $this->assertSame([$expected], array_column($batch['definitions'][$printing['card']]['abilities'], 'reference_text'));
    }

    public function test_superlaser_technician_keeps_the_printed_wording_before_the_erratum(): void
    {
        $key = 'star-wars-unlimited-spark-of-rebellion-en-105';
        $batch = $this->realBatch($key);
        $printing = $batch['printings'][$key];
        $definition = $batch['definitions'][$printing['card']];
        $blocks = $printing['observation']['snapshot']['blocks']['value'];

        $this->assertSame(['When Defeated: You may put this unit into play as a resource and ready it.'], array_map(fn ($block) => $block['text']['value'][0]['text'], $blocks));
        $this->assertSame(['When Defeated: You may resource this unit and ready it.'], array_column($definition['abilities'], 'reference_text'));
        $this->assertContains('https://starwarsunlimited.com/cards?cid=8954587682', array_column($definition['sources'], 'url'));
    }

    #[DataProvider('verifiedMagicTypeTerms')]
    public function test_magic_preserves_each_printed_type_term(string $key, string $language, string $field, array $terms): void
    {
        $fields = $this->realPrinting($key)['observation']['snapshot']['fields'];
        $expected = array_map(fn (string $term) => ['language_code' => $language, 'text' => $term], $terms);

        $this->assertSame(['status' => 'known', 'value' => $expected], $fields[$field]);
    }

    public static function verifiedMagicTypeTerms(): iterable
    {
        $horror = 'magic-international-khans-of-tarkir-zh-hans-8de1c511-069b-479a-b03a-fd97998892f2';
        $chandra = 'magic-international-foundations-ja-c912db6f-d4e4-4e34-92a8-881b3a0473aa';
        yield 'Chinese creature' => [$horror, 'zh-Hans', 'types', ['生物']];
        yield 'Chinese horror' => [$horror, 'zh-Hans', 'subtypes', ['惊惧兽']];
        yield 'Japanese legendary' => [$chandra, 'ja', 'supertypes', ['伝説の']];
        yield 'Japanese planeswalker' => [$chandra, 'ja', 'types', ['プレインズウォーカー']];
        yield 'English cat and avatar' => ['magic-international-foundations-en-524a5d93-26ed-436d-a437-dc9460acce98', 'en', 'subtypes', ['Cat', 'Avatar']];
        yield 'French cat and avatar' => ['magic-international-foundations-fr-e5f2053d-c8e1-4063-81d6-a6e2fa70752f', 'fr', 'subtypes', ['chat', 'avatar']];
    }

    public function test_real_printings_keep_the_selected_finish_when_the_supplier_offers_alternatives(): void
    {
        $arahbo = $this->realPrinting('magic-international-foundations-en-524a5d93-26ed-436d-a437-dc9460acce98');
        $oddish = $this->realPrinting('pokemon-international-obsidian-flames-fr-tcgdex-sv03-001');

        $this->assertSame('nonfoil', $arahbo['source_identity']['finish'] ?? null);
        $this->assertSame('non_holo', $oddish['source_identity']['finish'] ?? null);
        $this->assertContains(['type' => 'source-variant', 'value' => 'endfynwn4n10gzq', 'namespace' => 'tcgdex'], $oddish['references'] ?? []);
    }

    public function test_only_source_attested_finishes_have_a_catalogue_trait(): void
    {
        $totals = ['attested' => 0, 'unrecorded' => 0];
        foreach (RealCardManifest::load()['batches'] as $batch) {
            foreach ($batch['printings'] as $key => $printing) {
                if (isset($printing['source_identity']['finish'])) {
                    $this->assertNotEmpty($printing['traits']['finish'] ?? null, $key);
                    $totals['attested']++;
                } else {
                    $this->assertArrayNotHasKey('finish', $printing['traits'] ?? [], $key);
                    $totals['unrecorded']++;
                }
            }
        }
        $this->assertSame(['attested' => 397, 'unrecorded' => 203], $totals);
        $this->assertSame('Poké Ball Reverse Holo', $this->realPrinting('pokemon-japanese-151-ja-tcgdex-sv2a-001')['traits']['finish']);
        $this->assertSame('Illustration Rare Holo', $this->realPrinting('pokemon-international-obsidian-flames-fr-tcgdex-sv03-202')['traits']['finish']);
        $this->assertSame('Inkwash Foil', $this->realPrinting('lorcana-first-chapter-fr-208')['traits']['finish']);
    }

    #[TestWith([52, 'Magie Continue', 'Continuous Spell'])]
    #[TestWith([53, 'Magie Continue', 'Continuous Spell'])]
    #[TestWith([54, 'Magie Continue', 'Continuous Spell'])]
    #[TestWith([57, 'Magie Jeu-Rapide', 'Quick-Play Spell'])]
    #[TestWith([61, 'Magie Jeu-Rapide', 'Quick-Play Spell'])]
    #[TestWith([65, 'Magie de Terrain', 'Field Spell'])]
    public function test_french_spell_symbols_are_transcribed_in_the_face_language(int $number, string $printed, string $reference): void
    {
        $key = 'yu-gi-oh-tcg-darkwing-blast-fr-otk-dabl-'.$number;
        $batch = $this->realBatch($key);
        $printing = $batch['printings'][$key];

        $this->assertSame(['status' => 'known', 'value' => [['language_code' => 'fr', 'text' => $printed]]], $printing['observation']['snapshot']['fields']['category']);
        $this->assertSame($reference, $batch['definitions'][$printing['card']]['fields']['category']);
    }

    public function test_magic_computed_values_stay_in_the_definition_and_costs_stay_on_the_printed_face(): void
    {
        $land = 'magic-international-foundations-en-8b90dc92-cb66-41d9-89f9-2b6e3cfc8082';
        $spell = 'magic-international-foundations-fr-e5f2053d-c8e1-4063-81d6-a6e2fa70752f';
        foreach ([[$land, '0', ['B', 'R']], [$spell, '3', ['W']]] as [$key, $value, $identity]) {
            $batch = $this->realBatch($key);
            $printing = $batch['printings'][$key];
            $fields = $batch['definitions'][$printing['card']]['fields'];
            $this->assertSame($value, $fields['mana_value']);
            $this->assertSame($identity, $fields['color_identity']);
        }
        $this->assertArrayNotHasKey('mana_cost', $this->realPrinting($land)['observation']['snapshot']['fields']);
        $this->assertSame(['status' => 'known', 'value' => [
            ['kind' => 'resource', 'symbol' => 'Generic', 'quantity' => '2'],
            ['kind' => 'resource', 'symbol' => 'W', 'quantity' => '1'],
        ]], $this->realPrinting($spell)['observation']['snapshot']['fields']['mana_cost']);

        $delver = $this->realPrinting('magic-international-innistrad-en-11bf83bb-c95b-4b4f-9a56-ce7a1816307a');
        $this->assertSame(['status' => 'known', 'value' => [['kind' => 'resource', 'symbol' => 'U', 'quantity' => '1']]], reset($delver['faces']['front'])['snapshot']['fields']['mana_cost']);
        $this->assertArrayNotHasKey('mana_cost', reset($delver['faces']['back'])['snapshot']['fields']);

        $counts = ['mana_value' => 0, 'color_identity' => 0];
        foreach (RealCardManifest::load()['batches'] as $batch) {
            if ($batch['parent'][0] !== 'magic') {
                continue;
            }
            foreach ($batch['printings'] as $key => $printing) {
                foreach ($printing['faces'] ?? ['front' => [$printing['observation']]] as $face => $placements) {
                    $fields = reset($placements)['snapshot']['fields'];
                    foreach (array_keys($counts) as $field) {
                        $this->assertSame(['status' => 'absent'], $fields[$field] ?? null, "$key/$face/$field");
                        $counts[$field]++;
                    }
                }
            }
        }
        $this->assertSame(['mana_value' => 51, 'color_identity' => 51], $counts);
    }

    public function test_luke_prints_power_and_hp_on_both_leader_faces(): void
    {
        $luke = $this->realPrinting('star-wars-unlimited-spark-of-rebellion-fr-9');
        foreach (['front', 'back'] as $face) {
            $fields = reset($luke['faces'][$face])['snapshot']['fields'];
            $this->assertSame(['status' => 'known', 'value' => '4'], $fields['power'] ?? null, $face);
            $this->assertSame(['status' => 'known', 'value' => 7], $fields['hp'] ?? null, $face);
        }
    }

    public function test_rejects_a_trait_dimension_missing_from_the_catalogue(): void
    {
        $manifest = $this->manifest();
        $manifest['batches'][0]['printings']['synthetic-card-ja']['traits'] = ['finsh' => 'Foil'];
        $this->assertInvalid(self::PRINTING.'.traits', $manifest);
    }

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

    private function realBatch(string $key): array
    {
        $this->assertFileExists(database_path('seeders/data/cards-real.php'));

        return collect(RealCardManifest::load()['batches'])->sole(fn ($batch) => isset($batch['printings'][$key]));
    }

    private function realPrinting(string $key): array
    {
        return $this->realBatch($key)['printings'][$key];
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

<?php

namespace Database\Seeders\Cards;

use App\Models\CardImage;
use App\Models\CardPrinting;
use App\Support\Cards\CardAssemblyProfiles;
use App\Support\Cards\CardProfile;
use App\Support\Cards\CardProfileRegistry;
use App\Support\Cards\CardProfileRules;
use App\Support\Cards\CardStructuredData;
use App\Support\Cards\CardTraitDimensions;
use App\Support\Catalog\CatalogRules;
use Closure;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\ValidationException;

/**
 * @phpstan-import-type CostComponent from CardStructuredData
 * @phpstan-import-type ExternalReference from CardStructuredData
 * @phpstan-import-type Measure from CardStructuredData
 * @phpstan-import-type ProfileValue from CardStructuredData
 * @phpstan-import-type Property from CardStructuredData
 * @phpstan-import-type UnrecordedObservation from CardStructuredData
 *
 * @phpstan-type Source array{url: string, organization: string, kind: 'publisher'|'observation', accessed_on: string, scope?: array{field?: string, language_code?: string, period?: string}}
 * @phpstan-type LocalizedText array{fr?: string, en?: string}
 * @phpstan-type Ability array{kind: string, name?: string, reference_text?: string, value?: string, cost?: list<CostComponent>, display_name?: LocalizedText, text?: LocalizedText}
 * @phpstan-type Part array{name?: string, subtitle?: string, role?: string, fields?: array<string, ProfileValue>, abilities?: array<string, Ability>, reference_flavor_text?: string, display_name?: LocalizedText, flavor_text?: LocalizedText}
 * @phpstan-type Definition array{name: string, reference_language: string, sources: non-empty-list<Source>, external_references?: list<ExternalReference>, parts?: array<string, Part>, subtitle?: string, fields?: array<string, ProfileValue>, abilities?: array<string, Ability>, reference_description?: string, reference_flavor_text?: string, display_name?: LocalizedText, description?: LocalizedText, flavor_text?: LocalizedText}
 * @phpstan-type SnapshotText list<array{language_code: string, text: string}>
 * @phpstan-type SnapshotField bool|int|string|SnapshotText|list<CostComponent>|list<Measure>|list<Property>
 * @phpstan-type TextObservation UnrecordedObservation|array{status: 'known', value: SnapshotText}
 * @phpstan-type Block array{kind: string, title: TextObservation, text: TextObservation, cost: UnrecordedObservation|array{status: 'known', value: list<CostComponent>}, value: UnrecordedObservation|array{status: 'known', value: string}}
 * @phpstan-type Snapshot array{version: 1, fields: array<string, UnrecordedObservation|array{status: 'known', value: SnapshotField}>, blocks: UnrecordedObservation|array{status: 'known', value: list<Block>}}
 * @phpstan-type Observation array{fragment?: string, snapshot: Snapshot}
 * @phpstan-type PhysicalIdentity array{provider: string, identifier: string, language_code: string, release?: string, illustration?: string, finish?: string}
 * @phpstan-type Reference array{type: string, value: string, namespace?: string, denominator?: string}
 * @phpstan-type Printing array{number: string, rarity?: string, name?: string, card?: string, group?: string, object_type?: string, denominator?: string, namespace?: string, artist?: string, traits?: array<string, string>, sources: non-empty-list<Source>, faces?: array<string, array<string, Observation>>, observation?: Observation, source_identity: PhysicalIdentity, images: array<string, string>, references?: list<Reference>}
 * @phpstan-type Assembly array{key: string, name: string, profile: string, result: string, members: array<string, array{string, string, string}>, sources: non-empty-list<Source>}
 * @phpstan-type Batch array{parent: array{string, string, string, string}, definitions: array<string, Definition>, printings: array<string, Printing>, assembly?: Assembly, families?: list<array{string, string}>}
 * @phpstan-type MediaAsset array{url: string, sha256: string, bytes: int, mime: string, width: int, height: int, kind: string, role: string, credit: string, alt_text: array<string, string>, sources: non-empty-list<Source>}
 * @phpstan-type CoverageEntry array{status: 'included'|'unattested'|'insufficient', count: int, reason: string, sources: non-empty-list<Source>}
 * @phpstan-type Manifest array{version: 1, captured_on: string, batches: list<Batch>, media: array<string, MediaAsset>, coverage: array<string, array<string, CoverageEntry>>}
 */
final class RealCardManifest
{
    /** @var list<string> */
    private const KEY = ['string', 'max:250', 'regex:/\A(?!(?:demo|real)-)[a-z0-9]+(?:-[a-z0-9]+)*\z/'];

    /** @var list<string> */
    private const ASSET_KEY = ['string', 'max:200', 'regex:/\A[a-z0-9][a-z0-9_-]*\z/'];

    /** @var list<string> */
    private const TEXT = ['string', 'max:255'];

    /** @return Manifest */
    public static function load(): array
    {
        $path = __DIR__.'/../data/cards-real.php';
        if (! is_file($path)) {
            throw ValidationException::withMessages([
                'manifest' => 'Le lot de référence database/seeders/data/cards-real.php est absent.',
            ]);
        }

        /** @var mixed $manifest */
        $manifest = require $path;
        if (! is_array($manifest)) {
            throw ValidationException::withMessages(['manifest' => __('validation.array', ['attribute' => 'manifest'])]);
        }

        /** @var Manifest $manifest */
        return $manifest;
    }

    /**
     * @param  array<string, mixed>  $manifest
     * @param  array<string, int>  $expectedPerGame
     */
    public static function validate(array $manifest, array $expectedPerGame): void
    {
        self::validateAt('', $manifest, [
            'version' => ['required', 'integer:strict', 'in:1'],
            'captured_on' => ['required', 'string', 'date_format:Y-m-d'],
            'batches' => ['required', 'array', 'list'],
            'batches.*' => ['required', 'array:parent,definitions,printings,assembly,families'],
            'batches.*.parent' => ['required', 'array', 'list', 'size:4'],
            'batches.*.parent.0' => ['required', Rule::in(array_keys($expectedPerGame)), ...self::KEY],
            'batches.*.parent.1' => ['required', ...self::KEY],
            'batches.*.parent.2' => ['required', ...self::KEY],
            'batches.*.parent.3' => self::languageRules(),
            'batches.*.definitions' => ['required', 'array'],
            'batches.*.definitions.*' => ['required', 'array'],
            'batches.*.printings' => ['required', 'array'],
            'batches.*.printings.*' => ['required', 'array'],
            'batches.*.assembly' => ['sometimes', 'required', 'array'],
            'batches.*.families' => ['sometimes', 'array', 'list'],
            'media' => ['required', 'array'],
            'media.*' => ['required', 'array'],
            'coverage' => ['required', 'array'],
            'coverage.*' => ['required', 'array'],
            'coverage.*.*' => ['required', 'array'],
        ]);
        /** @var Manifest $manifest */
        $profiles = app(CardProfileRegistry::class);
        $errors = $counts = $keys = $identities = $definitions = [];
        foreach ($manifest['media'] as $key => $asset) {
            self::validateMedia($key, $asset);
        }
        foreach ($manifest['batches'] as $index => $batch) {
            /** @var Batch $batch */
            $root = "batches.$index";
            [$game, , , $language] = $batch['parent'];
            if (! in_array($game, $profiles->keys(), true)) {
                throw ValidationException::withMessages(["$root.parent.0" => 'Ce jeu ne possède pas de profil de cartes.']);
            }
            $profile = $profiles->get($game);
            $language = CatalogRules::languageCode($language);
            $counts[$game][$language] = ($counts[$game][$language] ?? 0) + count($batch['printings']);
            foreach ($batch['definitions'] as $key => $definition) {
                $path = "$root.definitions.$key";
                self::validateDefinition($key, $definition, $profile, $path);
                $identity = self::definitionIdentity($definition);
                if (isset($definitions[$game][$key]) && $definitions[$game][$key] !== $identity) {
                    $errors[$path] = 'Cette définition est réutilisée avec un contenu de référence différent.';
                }
                $definitions[$game][$key] = $identity;
            }
            foreach ($batch['printings'] as $key => $printing) {
                $path = "$root.printings.$key";
                self::validatePrinting($key, $printing, $path);
                if (isset($keys[$game][$key])) {
                    $errors[$path] = "Clé d’impression déjà utilisée dans {$keys[$game][$key]}.";
                }
                $keys[$game][$key] = $path;

                $physical = self::physicalIdentity($printing['source_identity']);
                if (isset($identities[$game][$physical])) {
                    $errors["$path.source_identity"] = "Impression physique déjà déclarée dans {$identities[$game][$physical]}.";
                }
                $identities[$game][$physical] = $path;
                if (CatalogRules::languageCode($printing['source_identity']['language_code']) !== $language) {
                    $errors["$path.source_identity.language_code"] = 'La langue de l’impression doit correspondre à celle de l’édition.';
                }
                self::validateFaces($key, $printing, $batch['definitions'], $manifest['media'], $profile, $language, $path, $errors);
            }
            self::validateRelations($batch, $root, $errors);
        }

        self::validateCoverage($manifest['coverage'], $expectedPerGame, $counts, $errors);

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /** @param MediaAsset $asset */
    private static function validateMedia(string $key, array $asset): void
    {
        self::validateAt("media.$key", [...$asset, 'key' => $key], [
            'key' => ['required', ...self::ASSET_KEY],
            'url' => ['required', 'string', 'url:http,https', 'max:2048'],
            'sha256' => ['required', 'string', 'regex:/\A[a-f0-9]{64}\z/'],
            'bytes' => ['required', 'integer:strict', 'between:1,5242880'],
            'mime' => ['required', 'string', 'in:image/jpeg,image/png,image/webp,image/avif'],
            'width' => ['required', 'integer:strict', 'between:1,4096'],
            'height' => ['required', 'integer:strict', 'between:1,4096'],
            'kind' => ['required', 'string', Rule::in(array_diff(CardImage::KINDS, ['demonstration']))],
            'role' => ['required', ...self::KEY],
            'credit' => ['required', ...self::TEXT],
            'alt_text' => ['required', 'array'],
            'alt_text.*' => ['required', ...self::TEXT],
            ...self::sourceRules(),
        ]);
        $seen = [];
        foreach (array_keys($asset['alt_text']) as $language) {
            $canonical = CatalogRules::languageCode($language);
            if (! CatalogRules::validLanguageCode($language) || isset($seen[$canonical])) {
                throw ValidationException::withMessages(["media.$key.alt_text.$language" => 'Code de langue invalide ou répété.']);
            }
            $seen[$canonical] = true;
        }
    }

    /** @param Definition $definition */
    private static function validateDefinition(string $key, array $definition, CardProfile $profile, string $path): void
    {
        self::validateAt($path, [...$definition, 'key' => $key], [
            'key' => ['required', ...self::KEY],
            'name' => ['required', ...self::TEXT],
            'reference_language' => self::languageRules(),
            'reference_description' => ['sometimes', 'required', 'string'],
            ...self::localizedTextRules('display_name'),
            ...self::localizedTextRules('description', long: true),
            ...self::sourceRules(),
            'external_references' => ['sometimes', 'array', 'list', 'max:100'],
            'external_references.*' => ['required', 'array:kind,identifier,url'],
            'external_references.*.kind' => ['required', ...self::KEY],
            'external_references.*.identifier' => ['required', ...self::TEXT],
            'external_references.*.url' => ['sometimes', 'required', 'string', 'url:http,https', 'max:2048'],
            'parts' => ['sometimes', 'required', 'array', 'prohibits:fields,abilities,reference_flavor_text,flavor_text'],
            'parts.*' => ['required', 'array'],
            'subtitle' => ['sometimes', 'required', ...self::TEXT],
            'fields' => ['sometimes', 'array'],
            'abilities' => ['sometimes', 'array'],
            'reference_flavor_text' => ['sometimes', 'required', 'string'],
            ...self::localizedTextRules('flavor_text', long: true),
        ]);

        if (isset($definition['parts'])) {
            foreach ($definition['parts'] as $partKey => $part) {
                self::validatePart($partKey, $part, $profile, "$path.parts.$partKey");
            }
        } else {
            self::validatePart('main', $definition, $profile, $path, closed: false);
        }
    }

    /** @param Part $part */
    private static function validatePart(string $key, array $part, CardProfile $profile, string $path, bool $closed = true): void
    {
        $rules = [
            'key' => ['required', ...self::KEY],
            'name' => ['sometimes', 'required', ...self::TEXT],
            'subtitle' => ['sometimes', 'required', ...self::TEXT],
            'role' => ['sometimes', 'required', ...self::KEY],
            'reference_flavor_text' => ['sometimes', 'required', 'string'],
            ...self::localizedTextRules('display_name'),
            ...self::localizedTextRules('flavor_text', long: true),
            'fields' => ['sometimes', 'array:'.implode(',', array_keys($profile->fields))],
            'abilities' => ['sometimes', 'array'],
            'abilities.*' => ['required', 'array:kind,name,reference_text,value,cost,display_name,text'],
        ];
        foreach (self::arrayData($part['fields'] ?? null) as $field => $value) {
            if (isset($profile->fields[$field])) {
                $rules += CardStructuredData::fieldRules("fields.$field", $profile->fields[$field]['kind']);
                if (is_string($value) && trim($value) === '') {
                    $rules["fields.$field"][] = 'required';
                }
            }
        }
        self::validateAt($path, [...$part, 'key' => $key], $rules, $closed);
        foreach ($part['abilities'] ?? [] as $abilityKey => $ability) {
            self::validateAt("$path.abilities.$abilityKey", [...$ability, 'key' => $abilityKey], [
                'key' => ['required', ...self::KEY],
                'kind' => ['required', 'string', Rule::in($profile->blocks)],
                'name' => ['sometimes', 'required', ...self::TEXT],
                'reference_text' => ['sometimes', 'required', 'string'],
                'value' => ['sometimes', 'required', 'string', 'max:64'],
                ...CardStructuredData::fieldRules('cost', 'cost'),
                'cost' => ['sometimes', 'array', 'list', 'max:30'],
                ...self::localizedTextRules('display_name'),
                ...self::localizedTextRules('text', long: true),
            ]);
        }
    }

    /** @param Printing $printing */
    private static function validatePrinting(string $key, array $printing, string $path): void
    {
        self::validateAt($path, [...$printing, 'key' => $key], [
            'key' => ['required', ...self::KEY],
            'number' => ['required', ...self::TEXT],
            'name' => ['sometimes', 'required', ...self::TEXT],
            'rarity' => ['sometimes', 'required', ...self::TEXT],
            'artist' => ['sometimes', 'required', ...self::TEXT],
            'namespace' => ['sometimes', 'required', ...self::TEXT],
            'denominator' => ['sometimes', 'required', ...self::TEXT],
            'card' => ['sometimes', 'required', ...self::KEY],
            'group' => ['sometimes', 'required', ...self::KEY],
            'object_type' => ['sometimes', 'required', 'string', Rule::in(CardPrinting::OBJECT_TYPES)],
            'traits' => ['sometimes', 'array:'.implode(',', array_keys(CardTraitDimensions::all()))],
            'traits.*' => ['required', ...self::TEXT],
            'source_identity' => ['required', 'array:provider,identifier,language_code,release,illustration,finish'],
            'source_identity.provider' => ['required', ...self::KEY],
            'source_identity.identifier' => ['required', ...self::TEXT],
            'source_identity.language_code' => self::languageRules(),
            'source_identity.release' => ['sometimes', 'required', ...self::TEXT],
            'source_identity.illustration' => ['sometimes', 'required', ...self::TEXT],
            'source_identity.finish' => ['sometimes', 'required', ...self::TEXT],
            ...self::sourceRules(),
            'images' => ['present', 'array:front,back'],
            'images.*' => ['required', ...self::ASSET_KEY],
            'faces' => ['sometimes', 'required', 'array:front,back', 'required_array_keys:front', 'prohibits:observation'],
            'faces.*' => ['required', 'array'],
            'faces.*.*' => ['required', 'array:fragment,snapshot'],
            'observation' => ['required_without:faces', 'array:fragment,snapshot'],
            'references' => ['sometimes', 'array', 'list'],
            'references.*' => ['required', 'array:type,value,namespace,denominator'],
            'references.*.type' => ['required', ...self::KEY],
            'references.*.value' => ['required', ...self::TEXT],
            'references.*.namespace' => ['sometimes', 'required', ...self::TEXT],
            'references.*.denominator' => ['sometimes', 'required', ...self::TEXT],
        ]);
    }

    /**
     * @param  Printing  $printing
     * @param  array<string, Definition>  $definitions
     * @param  array<string, MediaAsset>  $media
     * @param  array<string, string>  $errors
     */
    private static function validateFaces(string $key, array $printing, array $definitions, array $media, CardProfile $profile, string $language, string $path, array &$errors): void
    {
        $definitionKey = $printing['card'] ?? $key;
        if (! isset($definitions[$definitionKey])) {
            $errors["$path.card"] = 'La définition de cette impression manque dans le lot.';
        }
        $faces = self::faces($key, $printing);
        foreach ($faces as $face => $placements) {
            $asset = $media[$printing['images'][$face] ?? ''] ?? null;
            if ($asset === null || ! in_array($asset['kind'], ['scan', 'provided'], true)) {
                $errors["$path.images.$face"] = 'Cette face exige un visuel de carte déclaré dans les médias.';
            }
            foreach ($placements as $placement => $observation) {
                $observationPath = isset($printing['faces']) ? "$path.faces.$face.$placement" : "$path.observation";
                [$card, $part] = array_pad(explode('/', $placement, 2), 2, '');
                $definition = $definitions[$card] ?? null;
                $partData = $definition['parts'][$part] ?? (! isset($definition['parts']) && $part === 'main' ? $definition : null);
                if ($partData === null) {
                    $errors[$observationPath] = 'Cette face désigne une partie de carte absente du lot.';
                } elseif (isset($definition['subtitle'])) {
                    $partData['subtitle'] ??= $definition['subtitle'];
                }
                self::validateAt($observationPath, $observation, [
                    'fragment' => ['sometimes', 'required', ...self::KEY],
                    'snapshot' => ['required', 'array'],
                ]);
                self::validateSnapshot($observation['snapshot'], $profile, $language, $partData, $observationPath);
            }
        }
        foreach (array_diff_key($printing['images'], $faces) as $face => $_) {
            $errors["$path.images.$face"] = 'Ce visuel ne correspond à aucune face déclarée.';
        }
    }

    /**
     * @param  array<string, mixed>  $snapshot
     * @param  Part|null  $part
     */
    private static function validateSnapshot(array $snapshot, CardProfile $profile, string $language, ?array $part, string $path): void
    {
        $fieldKinds = [
            ...array_column($profile->fields, 'kind', 'key'),
            'name' => 'text', 'subtitle' => 'text', 'types' => 'text', 'flavor_text' => 'long-text',
        ];
        $fields = self::arrayData($snapshot['fields'] ?? null);
        $blocks = self::arrayData($snapshot['blocks'] ?? null);
        $rules = [
            'snapshot' => ['required', 'array:version,fields,blocks'],
            'snapshot.version' => ['required', 'integer:strict', 'in:1'],
            'snapshot.fields' => ['required', 'array:'.implode(',', array_keys($fieldKinds))],
            'snapshot.fields.name.status' => ['required', 'in:known'],
            ...CardProfileRules::observationRules('snapshot.blocks', $snapshot['blocks'] ?? null, [
                'snapshot.blocks.value' => ['array', 'list', 'min:1', 'max:100'],
                'snapshot.blocks.value.*' => ['required', 'array:kind,title,text,cost,value'],
                'snapshot.blocks.value.*.kind' => ['required', 'string', Rule::in($profile->blocks)],
            ], allowUnknown: false),
        ];
        foreach ($fieldKinds as $field => $kind) {
            $required = match ($field) {
                'name' => true,
                'subtitle' => isset($part['subtitle']),
                'flavor_text' => isset($part['reference_flavor_text']),
                default => isset($part['fields'][$field]),
            };
            if ($required || array_key_exists($field, $fields)) {
                $fieldPath = "snapshot.fields.$field";
                $rules += CardProfileRules::observationRules(
                    $fieldPath, $fields[$field] ?? null, self::printedValueRules("$fieldPath.value", $kind, $language), allowUnknown: false,
                );
            }
        }
        foreach (array_slice(self::arrayData($blocks['value'] ?? null), 0, 100, preserve_keys: true) as $index => $block) {
            $block = self::arrayData($block);
            foreach (['title' => 'text', 'text' => 'long-text', 'cost' => 'cost', 'value' => 'symbol'] as $name => $kind) {
                $blockPath = "snapshot.blocks.value.$index.$name";
                $rules += CardProfileRules::observationRules(
                    $blockPath, $block[$name] ?? null, self::printedValueRules("$blockPath.value", $kind, $language), allowUnknown: false,
                );
            }
        }

        self::validateAt($path, ['snapshot' => $snapshot], $rules);
    }

    /** @return array<string, list<In|string|Closure>> */
    private static function printedValueRules(string $path, string $kind, string $language): array
    {
        return match ($kind) {
            'text', 'terms', 'long-text' => [
                $path => ['array', 'list', 'min:1', 'max:100'],
                "$path.*" => ['required', 'array:language_code,text'],
                "$path.*.language_code" => self::languageRules($language),
                "$path.*.text" => ['required', 'string', $kind === 'long-text' ? 'max:10000' : 'max:255'],
            ],
            default => CardStructuredData::fieldRules($path, $kind),
        };
    }

    /**
     * The collector must supply release, illustration and finish when the provider
     * identifier does not already distinguish the applicable physical variants.
     *
     * @param  PhysicalIdentity  $identity
     */
    private static function physicalIdentity(array $identity): string
    {
        return serialize([
            $identity['provider'], $identity['identifier'], CatalogRules::languageCode($identity['language_code']),
            $identity['release'] ?? null, $identity['illustration'] ?? null, $identity['finish'] ?? null,
        ]);
    }

    /**
     * @param  Definition  $definition
     * @return array<string, mixed>
     */
    private static function definitionIdentity(array $definition): array
    {
        unset($definition['sources']);
        $definition['reference_language'] = CatalogRules::languageCode($definition['reference_language']);
        ksort($definition);

        return $definition;
    }

    /**
     * @param  Printing  $printing
     * @return array<string, array<string, Observation>>
     */
    private static function faces(string $key, array $printing): array
    {
        if (isset($printing['faces'])) {
            return $printing['faces'];
        }

        return isset($printing['observation'])
            ? ['front' => [($printing['card'] ?? $key).'/main' => $printing['observation']]]
            : [];
    }

    /**
     * @param  Batch  $batch
     * @param  array<string, string>  $errors
     */
    private static function validateRelations(array $batch, string $root, array &$errors): void
    {
        if (isset($batch['families'])) {
            self::validateAt($root, ['families' => $batch['families']], [
                'families' => ['array', 'list'],
                'families.*' => ['required', 'array', 'list', 'size:2'],
                'families.*.*' => ['required', ...self::KEY],
            ]);
            foreach ($batch['families'] as $index => [$first, $second]) {
                if ($first === $second || ! isset($batch['definitions'][$first], $batch['definitions'][$second])) {
                    $errors["$root.families.$index"] = 'Une famille exige deux définitions différentes présentes dans le lot.';
                }
            }
        }

        if (isset($batch['assembly'])) {
            $assembly = $batch['assembly'];
            self::validateAt("$root.assembly", $assembly, [
                'key' => ['required', ...self::KEY],
                'name' => ['required', ...self::TEXT],
                'profile' => ['required', 'string', Rule::in(CardAssemblyProfiles::keys())],
                'result' => ['required', ...self::KEY],
                'members' => ['required', 'array', 'max:100'],
                'members.*' => ['required', 'array', 'list', 'size:3'],
                'members.*.0' => ['required', ...self::KEY],
                'members.*.1' => ['required', 'string', 'in:front,back'],
                'members.*.2' => ['required', 'string', 'max:501'],
                ...self::sourceRules(),
            ]);
            if (! isset($batch['definitions'][$assembly['result']])) {
                $errors["$root.assembly.result"] = 'La définition du résultat de l’assemblage manque dans le lot.';
            }
            $slots = CardAssemblyProfiles::slots($assembly['profile'], array_keys($assembly['members']));
            if (array_diff($slots, array_keys($assembly['members'])) !== [] || count($slots) !== count($assembly['members'])) {
                $errors["$root.assembly.members"] = 'Les emplacements doivent correspondre au profil de l’assemblage.';
            }
            foreach ($assembly['members'] as $slot => [$printing, $face, $part]) {
                $faces = isset($batch['printings'][$printing]) ? self::faces($printing, $batch['printings'][$printing]) : [];
                if (! isset($faces[$face][$part])) {
                    $errors["$root.assembly.members.$slot"] = 'La partie imprimée de ce membre manque dans le lot.';
                }
            }
        }
    }

    /**
     * @param  array<string, array<string, CoverageEntry>>  $coverage
     * @param  array<string, int>  $expected
     * @param  array<string, array<string, int>>  $counts
     * @param  array<string, string>  $errors
     */
    private static function validateCoverage(array $coverage, array $expected, array $counts, array &$errors): void
    {
        foreach ($coverage as $game => $languages) {
            if (! array_key_exists($game, $expected)) {
                $errors["coverage.$game"] = 'Ce jeu ne fait pas partie du périmètre attendu.';
            }
            $seen = [];
            foreach ($languages as $code => $entry) {
                $path = "coverage.$game.$code";
                self::validateAt($path, [...$entry, 'language_code' => $code], [
                    'language_code' => self::languageRules(),
                    'status' => ['required', 'string', 'in:included,unattested,insufficient'],
                    'count' => ['required', 'integer:strict', 'min:0'],
                    'reason' => ['required', 'string'],
                    ...self::sourceRules(),
                ]);
                $language = CatalogRules::languageCode($code);
                if (isset($seen[$language])) {
                    $errors[$path] = 'La couverture comporte déjà une entrée pour cette langue.';
                }
                $seen[$language] = true;
                $actual = $counts[$game][$language] ?? 0;
                if ($entry['count'] !== $actual || ($entry['status'] === 'included') !== ($actual > 0)) {
                    $errors["$path.count"] = "Le nombre et le statut doivent correspondre aux $actual impressions du lot.";
                }
            }
            foreach (array_diff_key($counts[$game] ?? [], $seen) as $language => $count) {
                $errors["coverage.$game.$language"] = "La couverture des $count impressions de cette langue manque.";
            }
        }
        foreach ($expected as $game => $count) {
            $actual = array_sum($counts[$game] ?? []);
            if ($actual !== $count || ! isset($coverage[$game])) {
                $errors["coverage.$game"] = "Ce jeu exige une couverture documentée pour $count impressions. Le lot en contient $actual.";
            }
        }
    }

    /** @return array<string, list<string|Closure>> */
    private static function sourceRules(): array
    {
        return [
            'sources' => ['required', 'array', 'list', 'max:30'],
            'sources.*' => ['required', 'array:url,organization,kind,accessed_on,scope'],
            'sources.*.url' => ['required', 'string', 'url:http,https', 'max:2048'],
            'sources.*.organization' => ['required', ...self::TEXT],
            'sources.*.kind' => ['required', 'string', 'in:publisher,observation'],
            'sources.*.accessed_on' => ['required', 'string', 'date_format:Y-m-d'],
            'sources.*.scope' => ['sometimes', 'array:field,language_code,period'],
            'sources.*.scope.field' => ['sometimes', 'required', ...self::TEXT],
            'sources.*.scope.language_code' => ['sometimes', ...self::languageRules()],
            'sources.*.scope.period' => ['sometimes', 'required', ...self::TEXT],
        ];
    }

    /** @return list<string|Closure> */
    private static function languageRules(?string $matching = null): array
    {
        return ['bail', 'required', 'string', 'max:255', static function (string $attribute, mixed $value, Closure $fail) use ($matching): void {
            if (! is_string($value) || ! CatalogRules::validLanguageCode($value)) {
                $fail('validation.catalog.regex')->translate();
            } elseif ($matching !== null && CatalogRules::languageCode($value) !== $matching) {
                $fail('La langue observée doit correspondre à celle de l’impression.');
            }
        }];
    }

    /** @return array<string, list<string>> */
    private static function localizedTextRules(string $root, bool $long = false): array
    {
        $text = $long ? ['string', 'max:10000'] : self::TEXT;

        return [
            $root => ['sometimes', 'array:fr,en'],
            "$root.fr" => ['sometimes', 'required', ...$text],
            "$root.en" => ['sometimes', 'required', ...$text],
        ];
    }

    /** @return array<array-key, mixed> */
    private static function arrayData(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, list<In|string|Closure>>  $rules
     */
    private static function validateAt(string $path, array $data, array $rules, bool $closed = true): void
    {
        $validator = Validator::make($data, $rules);
        $messages = $validator->errors()->messages();
        // Laravel skips array rules on blank strings, including for fields marked present.
        foreach (array_keys($validator->getRules()) as $field) {
            $value = $validator->getValue($field);
            if (! isset($messages[$field]) && is_string($value) && trim($value) === '' && $validator->hasRule($field, 'Array')) {
                $messages[$field] = [__('validation.array', ['attribute' => $field])];
            }
        }
        if ($closed) {
            foreach (array_diff_key($data, $rules) as $field => $value) {
                $messages[$field] = ['Ce champ ne fait pas partie du contrat du lot.'];
            }
        }

        if ($messages === []) {
            return;
        }
        $localized = [];
        foreach ($messages as $field => $errors) {
            $localized[$path === '' ? $field : "$path.$field"] = $errors;
        }

        throw ValidationException::withMessages($localized);
    }
}

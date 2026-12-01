<?php

namespace Database\Seeders\Cards;

use App\Actions\Cards\CardCopyData;
use App\Actions\Catalog\SaveCatalogRecord;
use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardAssembly;
use App\Models\CardAssemblyMember;
use App\Models\CardCatalogEntry;
use App\Models\CardImage;
use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\CardPrintingLanguage;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingState;
use App\Models\CardPrintingTrait;
use App\Models\CardRecord;
use App\Models\CardReference;
use App\Models\CardRelation;
use App\Models\CardTraitTerm;
use App\Models\CardVariantGroup;
use App\Models\ExpansionEdition;
use App\Models\Game;
use App\Models\Language;
use App\Services\CatalogImages;
use App\Support\Cards\CardTraitDimensions;
use App\Support\Catalog\CatalogRules;
use Closure;
use DateTimeInterface;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * @phpstan-import-type Ability from RealCardManifest
 * @phpstan-import-type Definition from RealCardManifest as RealDefinition
 * @phpstan-import-type Observation from RealCardManifest as RealObservation
 * @phpstan-import-type Reference from RealCardManifest
 * @phpstan-import-type PhysicalIdentity from RealCardManifest
 * @phpstan-import-type SourceInput from CardSeedData
 *
 * @phpstan-type Attributes array<string, mixed>
 * @phpstan-type MediaAttributes array{image: UploadedFile, kind?: string, role?: string, credit?: ?string, alt_text?: array<string, string>, sources?: list<SourceInput>}
 * @phpstan-type Part array{name?: string, subtitle?: string, role?: string, fields?: Attributes, abilities?: array<string, Ability>, reference_flavor_text?: string, display_name?: array<string, string>, flavor_text?: array<string, string>}
 * @phpstan-type DemoDefinition array{name: string, sources: non-empty-list<SourceInput>, external_references?: list<Attributes>, parts?: array<string, Part>, subtitle?: string, fields?: Attributes, abilities?: array<string, Ability>}
 * @phpstan-type Definition RealDefinition|DemoDefinition
 * @phpstan-type Observation RealObservation|array{fragment?: string, fields?: array<string, string|int|bool>, absent?: list<string>, blocks?: 'absent'|'unknown'}
 * @phpstan-type Printing array{number: string, rarity?: string, name?: string, card?: string, group?: string, object_type?: string, denominator?: string, namespace?: string, artist?: string, traits?: array<string, string>, sources?: list<SourceInput>, faces?: array<string, array<string, Observation>>, observation?: Observation, source_identity?: PhysicalIdentity, images?: array<string, string>, references?: list<Reference>}
 * @phpstan-type Assembly array{key: string, name: string, profile: string, result: string, members: array<string, array{string, string, string}>, sources: list<SourceInput>}
 * @phpstan-type Batch array{parent: array{string, string, string, string}, definitions: array<string, Definition>, printings: array<string, Printing>, assembly?: Assembly, families?: list<array{string, string}>}
 * @phpstan-type ResolvedBatch array{data: Batch, game: Game, edition: ExpansionEdition}
 * @phpstan-type Counts array{resolved: int, created: int, reused: int, preserved: int}
 * @phpstan-type VariantShape array{type: string, parts: list<string>}
 * @phpstan-type ReferenceContent array{type: string, value: string, namespace: ?string, denominator: ?string}
 */
final class CardSeedWriter
{
    private bool $writing = false;

    private string $prefix;

    /** @var array<string, int> */
    private array $languageIds = [];

    /** @var array<string, array<string, MediaAttributes|array{}>> */
    private array $media = [];

    /** @var array<int, array<string, non-empty-list<SourceInput>>> */
    private array $definitionSources = [];

    /** @var array<string, array{id: int, printings: non-empty-array<string, VariantShape>}> */
    private array $variantGroups = [];

    /** @var array<string, CardPrinting> */
    private array $pendingPublication = [];

    private bool $preserved = false;

    public function __construct(
        private readonly SaveCatalogRecord $saveCatalog,
        private readonly CatalogImages $images,
    ) {}

    /**
     * @param  list<Batch>  $batches
     * @param  Closure(?string, string): (MediaAttributes|array{})  $imageResolver  A null key allows optional media on an assembly, or the demonstration placeholder.
     * @return array<string, array<string, Counts>>
     */
    public function seed(array $batches, string $prefix, Closure $imageResolver): array
    {
        if (preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*-\z/', $prefix) !== 1) {
            throw ValidationException::withMessages(['prefix' => 'Le préfixe des clés de cartes est invalide.']);
        }

        return DB::transaction(function (Connection $connection) use ($batches, $prefix, $imageResolver): array {
            $this->prefix = $prefix;
            try {
                $this->resolveParents($batches);
                $this->languageIds = $this->languageIndex();
                $this->media = $this->prepareMedia($batches, $imageResolver);
                $codes = $this->languageCodes($batches);
                CardCopyData::lock($connection, function () use ($batches): array {
                    $resolved = $this->resolveParents($batches);

                    return [...array_column($resolved, 'edition'), ...$this->publishedPrintings($resolved)];
                }, [], $codes);
                $this->languageIds = $this->languageIndex();
                $resolved = $this->resolveParents($batches);
                $this->resolveMediaSources();

                // Check the whole graph under the catalogue locks before allowing any insert.
                foreach ($resolved as ['data' => $data, 'game' => $game, 'edition' => $edition]) {
                    $this->applyBatch($data, $game, $edition);
                }
                $this->assertCompatibleGroups();

                // A repaired variant can gain rules while a visible peer still lacks them.
                // Hide every affected existing printing before changing any of their graphs.
                foreach ($this->pendingPublication as $printing) {
                    $this->saveCatalog->handle($printing, ['is_visible' => false]);
                }
                $this->writing = true;
                $report = [];
                foreach ($resolved as ['data' => $data, 'game' => $game, 'edition' => $edition]) {
                    $language = CatalogRules::languageCode($data['parent'][3]);
                    $counts = $this->applyBatch($data, $game, $edition);
                    $report[$game->slug][$language] ??= ['resolved' => 0, 'created' => 0, 'reused' => 0, 'preserved' => 0];
                    foreach ($counts as $label => $count) {
                        $report[$game->slug][$language][$label] += $count;
                    }
                }
                foreach ($this->pendingPublication as $printing) {
                    $this->saveCatalog->handle($printing, ['is_visible' => true]);
                }

                return $report;
            } finally {
                $this->writing = false;
                $this->preserved = false;
                $this->languageIds = $this->media = [];
                $this->definitionSources = $this->variantGroups = [];
                $this->pendingPublication = [];
            }
        });
    }

    /** @return array<string, int> */
    private function languageIndex(): array
    {
        return Language::query()->pluck('id', 'code')->mapWithKeys(
            static fn (int $id, string $code): array => [CatalogRules::languageCode($code) => $id],
        )->all();
    }

    /**
     * @param  list<Batch>  $batches
     * @return list<string>
     */
    private function languageCodes(array $batches): array
    {
        $codes = array_map(static fn (array $batch): string => $batch['parent'][3], $batches);
        $byId = array_flip($this->languageIds);
        array_walk_recursive($batches, static function (mixed $value, string|int $key) use (&$codes, $byId): void {
            if (is_string($value) && in_array($key, ['language_code', 'reference_language'], true)) {
                $codes[] = $value;
            } elseif (is_int($value) && $key === 'language_id' && isset($byId[$value])) {
                $codes[] = $byId[$value];
            } elseif (is_string($key) && in_array($key, ['fr', 'en'], true)) {
                $codes[] = $key;
            }
        });
        foreach ($this->media as $assets) {
            foreach ($assets as $media) {
                $codes = [...$codes, ...array_keys($media['alt_text'] ?? [])];
                foreach ($media['sources'] ?? [] as $source) {
                    $scope = $source['scope'] ?? [];
                    $id = $scope['language_id'] ?? null;
                    $code = $scope['language_code'] ?? ($id === null ? null : ($byId[$id] ?? null));
                    if ($code !== null) {
                        $codes[] = $code;
                    }
                }
            }
        }

        return $codes;
    }

    /**
     * @param  list<Batch>  $batches
     * @param  Closure(?string, string): (MediaAttributes|array{})  $resolve
     * @return array<string, array<string, MediaAttributes|array{}>>
     */
    private function prepareMedia(array $batches, Closure $resolve): array
    {
        $media = [];
        foreach ($batches as $batch) {
            $code = CatalogRules::languageCode($batch['parent'][3]);
            $keys = isset($batch['assembly']) ? [''] : [];
            foreach ($batch['printings'] as $printing) {
                foreach (array_keys($printing['faces'] ?? ['front' => []]) as $face) {
                    $keys[] = $printing['images'][$face] ?? '';
                }
            }
            foreach (array_unique($keys) as $key) {
                $media[$code][$key] ??= $resolve($key === '' ? null : $key, $code);
                if ($key !== '' && $media[$code][$key] === []) {
                    throw ValidationException::withMessages(['image' => "Visuel manquant pour $code/$key."]);
                }
            }
        }

        return $media;
    }

    private function resolveMediaSources(): void
    {
        foreach ($this->media as $language => $assets) {
            foreach ($assets as $key => $media) {
                if ($media !== []) {
                    $this->media[$language][$key] = [
                        ...$media, 'sources' => CardSeedData::sources($media['sources'] ?? [], $this->languageIds, $language),
                    ];
                }
            }
        }
    }

    /**
     * @param  list<Batch>  $manifest
     * @return list<ResolvedBatch>
     */
    private function resolveParents(array $manifest): array
    {
        $errors = [];
        $batches = [];
        foreach ($manifest as $data) {
            [$slug, $catalogKey, $expansionKey, $code] = $data['parent'];
            $path = implode('/', $data['parent']);
            $game = Game::query()->where('slug', $slug)->first();
            if ($game === null) {
                $errors[] = "Jeu manquant pour $path.";

                continue;
            }
            if ($game->card_profile_key !== $slug) {
                $errors[] = "Profil incompatible pour $path (profil attendu : $slug).";
            }
            $catalog = $game->catalogs()->where('key', $catalogKey)->first();
            $expansion = $catalog?->expansions()->where('key', $expansionKey)->first();
            $edition = $expansion?->editions()->whereHas('language', fn ($query) => $query->whereRaw('lower(code) = ?', [strtolower(CatalogRules::languageCode($code))]))->first();
            if ($edition === null) {
                $errors[] = "Catalogue, extension ou édition manquants pour $path.";

                continue;
            }
            $batches[] = ['data' => $data, 'game' => $game, 'edition' => $edition];
        }
        if ($errors !== []) {
            throw ValidationException::withMessages(['parents' => $errors]);
        }

        return $batches;
    }

    /**
     * @param  list<ResolvedBatch>  $batches
     * @return list<CardPrinting>
     */
    private function publishedPrintings(array $batches): array
    {
        $published = [];
        foreach ($batches as ['data' => $data, 'game' => $game]) {
            $keys = array_map(fn (string $key): string => $this->prefix.$key, array_keys($data['printings']));
            $printings = $game->cardPrintings()->whereIn('key', $keys)->where('is_visible', true)->get();
            array_push($published, ...$printings->all());
        }

        return $published;
    }

    /** @param list<string> $faces */
    private function hasMissingSide(CardPrinting $printing, array $faces): bool
    {
        return array_diff($faces, $printing->sides->pluck('side')->all()) !== [];
    }

    /**
     * @param  Batch  $data
     * @return Counts
     */
    private function applyBatch(array $data, Game $game, ExpansionEdition $edition): array
    {
        $language = CatalogRules::languageCode($data['parent'][3]);
        $cards = $parts = $printings = $placements = $preservedDefinitions = [];
        /** @var array<string, array{created: bool, preserved: bool}> $results */
        $results = [];
        foreach ($data['definitions'] as $key => $definition) {
            $this->preserved = false;
            $referenceCode = CatalogRules::languageCode($definition['reference_language'] ?? $language);
            $referenceLanguage = $this->languageIds[$referenceCode];
            // Repeated definitions share the provenance selected by the first batch.
            $sources = $this->definitionSources[$game->id][$key] ??= $definition['sources'];
            $card = $cards[$key] = $this->ensure(Card::class, ['game_id' => $game->id, 'key' => $this->prefix.$key], [
                'name' => $definition['name'], 'reference_language_id' => $referenceLanguage, 'is_visible' => true,
                'sources' => CardSeedData::sources($sources, $this->languageIds, $referenceCode),
                'verified_on' => max(array_column($sources, 'accessed_on')),
                'external_references' => $definition['external_references'] ?? [],
                ...Arr::only($definition, ['reference_description', 'display_name', 'description']),
            ], ['reference_language_id' => $referenceLanguage]);
            $partOrder = 0;
            foreach ($definition['parts'] ?? ['main' => $definition] as $partKey => $part) {
                $partRecord = $parts[$key.'/'.$partKey] = $this->ensure(CardPart::class, ['card_id' => $this->id($card), 'key' => $this->prefix.$partKey], [
                    'name' => $part['name'] ?? $definition['name'], 'subtitle' => $part['subtitle'] ?? $definition['subtitle'] ?? null,
                    'role' => $part['role'] ?? 'main', 'characteristics' => $part['fields'] ?? [], 'sort_order' => $partOrder++,
                    ...Arr::only($part, ['reference_flavor_text', 'display_name', 'flavor_text']),
                ]);
                $abilityOrder = 0;
                foreach ($part['abilities'] ?? [] as $abilityKey => $ability) {
                    $this->ensure(CardAbility::class, ['card_part_id' => $this->id($partRecord), 'key' => $this->prefix.$abilityKey], [
                        ...$ability, 'sort_order' => $abilityOrder++,
                    ]);
                }
            }
            $preservedDefinitions[$key] = $this->hasPreservation();
        }

        foreach ($data['families'] ?? [] as [$first, $second]) {
            [$source, $target] = [min($this->id($cards[$first]), $this->id($cards[$second])), max($this->id($cards[$first]), $this->id($cards[$second]))];
            $this->preserved = false;
            $sources = [];
            foreach ([$first, $second] as $key) {
                $definition = $data['definitions'][$key];
                array_push($sources, ...CardSeedData::sources($definition['sources'], $this->languageIds, $definition['reference_language'] ?? $language));
            }
            $this->ensure(CardRelation::class, ['source_card_id' => $source, 'target_card_id' => $target, 'type' => 'mechanical_family'], [
                'sources' => $sources,
            ]);
            if ($this->hasPreservation()) {
                $preservedDefinitions[$first] = $preservedDefinitions[$second] = true;
            }
        }

        foreach ($data['printings'] as $key => $attributes) {
            $definitionKey = $attributes['card'] ?? $key;
            $definition = $data['definitions'][$definitionKey];
            $faces = $attributes['faces'] ?? ['front' => [$definitionKey.'/main' => $attributes['observation'] ?? []]];
            $this->preserved = $preservedDefinitions[$definitionKey];
            foreach ($faces as $faceParts) {
                foreach (array_keys($faceParts) as $part) {
                    $this->preserved = $this->preserved || $preservedDefinitions[explode('/', $part, 2)[0]];
                }
            }
            [$printing, $surfacePlacements, $created] = $this->applyPrinting($key, $attributes, $definition, $faces, $parts, $edition, $language);
            $printings[$key] = $printing;
            $placements[$key] = $surfacePlacements;
            $results[$key] = ['created' => $created, 'preserved' => $this->hasPreservation()];
        }

        if (isset($data['assembly'])) {
            $this->preserved = false;
            if (! $this->writing) {
                $this->assertAssemblyMembers($data['assembly'], $data['printings']);
            }
            $this->applyAssembly($data['assembly'], $cards, $printings, $placements, $game->id, $language);
            if ($this->hasPreservation()) {
                foreach ($data['assembly']['members'] as [$key]) {
                    $results[$key] = [...$results[$key], 'preserved' => true];
                }
            }
        }

        $counts = ['resolved' => count($results), 'created' => 0, 'reused' => 0, 'preserved' => 0];
        foreach ($results as ['created' => $created, 'preserved' => $preserved]) {
            $counts[$created ? 'created' : 'reused']++;
            $counts['preserved'] += (int) (! $created && $preserved);
        }

        return $counts;
    }

    /**
     * @param  Printing  $data
     * @param  Definition  $definition
     * @param  array<string, array<string, Observation>>  $faces
     * @param  array<string, CardPart>  $parts
     * @return array{CardPrinting, array<string, array<string, CardPrintingPart>>, bool}
     */
    private function applyPrinting(string $key, array $data, array $definition, array $faces, array $parts, ExpansionEdition $edition, string $languageCode): array
    {
        $gameId = $edition->game_id;
        $language = $edition->language_id;
        $name = $data['name'] ?? $definition['name'];
        $sources = CardSeedData::sources($data['sources'] ?? $definition['sources'], $this->languageIds, $languageCode);
        $group = $this->ensure(CardVariantGroup::class, ['game_id' => $gameId, 'key' => $this->variantGroupKey($key, $data)], ['name' => $definition['name']]);
        $identity = ['game_id' => $gameId, 'key' => $this->prefix.$key];
        $publicationKey = implode('/', $identity);
        $shape = ['variant_group_id' => $this->id($group), 'object_type' => $data['object_type'] ?? 'card', 'language_mode' => 'known'];
        $printing = $this->ensure(CardPrinting::class, $identity, [
            ...$shape, 'name' => $name, 'sources' => $sources, 'is_visible' => ! isset($this->pendingPublication[$publicationKey]),
        ], $shape, ['is_visible' => false]);
        $printingId = $this->id($printing);
        $created = ! $printing->exists || $printing->wasRecentlyCreated;

        $primaryLanguage = $printing->languages()->where('is_primary', true)->first();
        $this->preserved = $this->preserved || ($primaryLanguage !== null && $primaryLanguage->language_id !== $language);
        $this->ensure(CardPrintingLanguage::class, ['printing_id' => $printingId, 'language_id' => $language], [
            'is_primary' => $primaryLanguage === null || $primaryLanguage->language_id === $language,
        ]);
        $this->ensure(CardCatalogEntry::class, ['printing_id' => $printingId, 'edition_id' => $edition->id], ['is_visible' => true]);
        $this->applyReferences($printing, $data);
        $traits = isset($data['rarity']) ? ['rarity' => $data['rarity'], ...($data['traits'] ?? [])] : ($data['traits'] ?? []);
        $this->applyTraits($printing, $traits, $gameId);

        $placements = [];
        foreach ($faces as $face => $faceParts) {
            $side = $this->ensure(CardPrintingSide::class, ['printing_id' => $printingId, 'side' => $face], [
                'illustration_credit' => $face === 'front' || ($this->prefix === 'demo-' && $key === 'luke-skywalker') ? ($data['artist'] ?? null) : null,
            ]);
            $sideId = $this->id($side);
            $default = $side->states()->where('is_default', true)->first();
            $usesDefault = $default === null || $default->key === $this->prefix.'standard';
            $this->preserved = $this->preserved || ! $usesDefault;
            $state = $this->ensure(CardPrintingState::class, ['side_id' => $sideId, 'key' => $this->prefix.'standard'], ['is_default' => $usesDefault]);
            $order = 0;
            $placementKeys = [];
            foreach ($faceParts as $partKey => $observation) {
                [$cardKey, $ruleKey] = explode('/', $partKey, 2);
                $fragment = $observation['fragment'] ?? null;
                $placementKey = $this->prefix.$cardKey.'-'.($fragment ?? $ruleKey);
                if (isset($placementKeys[$placementKey])) {
                    $this->conflict($printing->key.'/'.$face.'/'.$placementKey, 'key');
                }
                $placementKeys[$placementKey] = true;
                $placementIdentity = ['state_id' => $this->id($state), 'key' => $placementKey];
                $partShape = ['card_part_id' => $this->id($parts[$partKey]), 'role' => 'rules', 'fragment_key' => $fragment];
                $placements[$face][$partKey] = $this->ensure(CardPrintingPart::class, $placementIdentity, [
                    ...$partShape, 'sort_order' => $order++, 'printed_snapshot' => $this->snapshot($observation, $language),
                ], $partShape);
            }
            $image = $printing->images()->where(function ($query) use ($sideId, $face): void {
                $query->where('side_id', $sideId);
                if ($face === 'front') {
                    $query->orWhereNull('side_id');
                }
            })->orderBy('id')->first();
            $this->applyImage(
                ['printing_id' => $printingId, 'side_id' => $sideId, 'state_id' => $this->id($state)],
                $this->media[$languageCode][$data['images'][$face] ?? ''],
                $image,
            );
        }

        if (! $this->writing) {
            $this->projectVariant($printing, $group, $placements, $parts, array_keys($faces));
        } elseif ($created) {
            $this->pendingPublication[$publicationKey] = $printing;
        }

        return [$printing, $placements, $created];
    }

    /** @param Printing $data */
    private function applyReferences(CardPrinting $printing, array $data): void
    {
        $owner = ['printing_id' => $this->id($printing), 'placement_id' => null];
        $collector = [
            'type' => 'collector-number', 'value' => $data['number'],
            'namespace' => $data['namespace'] ?? null, 'denominator' => $data['denominator'] ?? null,
        ];
        $references = [];
        if (isset($data['source_identity'])) {
            $identity = $data['source_identity'];
            $references[] = [
                'type' => 'source-identity', 'namespace' => $identity['provider'],
                'value' => $identity['identifier'], 'denominator' => CatalogRules::languageCode($identity['language_code']),
            ];
            foreach (['release', 'illustration', 'finish'] as $distinction) {
                if (isset($identity[$distinction])) {
                    $references[] = [
                        'type' => 'source-'.$distinction, 'namespace' => $identity['provider'], 'value' => $identity[$distinction],
                    ];
                }
            }
        }
        array_push($references, ...($data['references'] ?? []));

        $secondary = [];
        foreach ($references as $reference) {
            $reference = [
                'type' => $reference['type'], 'value' => $reference['value'],
                'namespace' => $reference['namespace'] ?? null, 'denominator' => $reference['denominator'] ?? null,
            ];
            $secondary[serialize($reference)] = $reference;
        }

        $existing = $printing->references()->orderBy('id')->get()->keyBy('id');
        $primary = $existing->firstWhere('is_primary', true);
        $pending = [$collector, ...array_values($secondary)];
        foreach ($pending as $order => $reference) {
            $match = $order === 0 && $primary !== null && $this->matches($primary, $reference)
                ? $primary
                : $existing->first(fn (CardReference $record): bool => $this->matches($record, $reference));
            if ($match !== null) {
                $this->claimReference($existing, $pending, $order, $match);
            }
        }

        // Type and namespace can still identify a reference after a value edit.
        // Keep the original order when several references share those fields.
        foreach ($pending as $order => $reference) {
            $scope = ['type' => $reference['type'], 'namespace' => $reference['namespace'], 'sort_order' => $order];
            $match = $existing->first(fn (CardReference $record): bool => $this->matches($record, $scope));
            if ($match !== null) {
                $this->claimReference($existing, $pending, $order, $match);
            }
        }
        foreach ($pending as $order => $reference) {
            $scope = Arr::only($reference, ['type', 'namespace']);
            $sameScope = array_filter($pending, static fn (array $candidate): bool => Arr::only($candidate, ['type', 'namespace']) === $scope);
            if (count($sameScope) === 1) {
                $candidates = $existing->filter(fn (CardReference $record): bool => $this->matches($record, $scope));
                $match = $candidates->count() === 1 ? $candidates->first() : null;
                if ($match !== null) {
                    $this->claimReference($existing, $pending, $order, $match);
                }
            }
        }

        // An unmatched primary can still be the edited collector number.
        if (isset($pending[0]) && $primary !== null && $existing->has($primary->id)) {
            $this->claimReference($existing, $pending, 0, $primary);
        }

        foreach ($pending as $order => $reference) {
            // Rank zero is also the default for unrelated manual references.
            $edited = $order === 0 ? null : $existing->firstWhere('sort_order', $order);
            if ($edited === null) {
                $this->ensure(CardReference::class, [...$owner, ...$reference, 'is_primary' => $order === 0 && $primary === null], ['sort_order' => $order]);
            } else {
                $this->claimReference($existing, $pending, $order, $edited);
            }
        }
    }

    /**
     * @param  Collection<int, CardReference>  $existing
     * @param  array<int, ReferenceContent>  $pending
     */
    private function claimReference(Collection $existing, array &$pending, int $order, CardReference $match): void
    {
        $this->recordPreservation($match, [
            ...$pending[$order], 'is_primary' => $order === 0, 'placement_id' => null, 'sort_order' => $order,
        ]);
        $existing->forget($match->id);
        unset($pending[$order]);
    }

    /** @param array<string, string> $traits */
    private function applyTraits(CardPrinting $printing, array $traits, int $gameId): void
    {
        foreach ($traits as $dimension => $name) {
            $key = $this->prefix.($this->prefix === 'demo-' ? Str::slug($name) : hash('sha256', $name));
            if (! CardTraitDimensions::all()[$dimension]['multiple']) {
                $existing = $printing->traits()->whereNull('side_id')->where('dimension', $dimension)->with('term')->first();
                if ($existing !== null) {
                    $this->compareBaseline($existing->term, ['game_id' => $gameId, 'dimension' => $dimension, 'key' => $key, 'name' => $name]);

                    continue;
                }
            }
            $term = $this->ensure(CardTraitTerm::class, ['game_id' => $gameId, 'dimension' => $dimension, 'key' => $key], ['name' => $name]);
            $this->ensure(CardPrintingTrait::class, ['printing_id' => $this->id($printing), 'side_id' => null, 'term_id' => $this->id($term)], []);
        }
    }

    /**
     * @param  array<string, array<string, CardPrintingPart>>  $placements
     * @param  array<string, CardPart>  $parts
     * @param  list<string>  $faces
     */
    private function projectVariant(CardPrinting $printing, CardVariantGroup $group, array $placements, array $parts, array $faces): void
    {
        if ($printing->exists && ! $printing->is_visible) {
            return;
        }
        $stored = $projected = $this->storedSignature($printing);
        foreach ($placements as $face) {
            foreach ($face as $key => $placement) {
                // New rules parts have no database ID during preflight.
                $part = $parts[$key]->id ?? $key;
                $projected[] = $part.'/'.($placement->fragment_key ?? '');
            }
        }

        $groupKey = $group->game_id.'/'.$group->key;
        $signature = $this->signature($projected);
        $this->variantGroups[$groupKey]['id'] = $this->id($group);
        $this->variantGroups[$groupKey]['printings'][$printing->key] = [
            'type' => $printing->object_type, 'parts' => $signature,
        ];
        if ($printing->exists && ($signature !== $this->signature($stored) || $this->hasMissingSide($printing, $faces))) {
            $this->pendingPublication[$printing->game_id.'/'.$printing->key] = $printing;
        }
    }

    /** @param Printing $data */
    private function variantGroupKey(string $key, array $data): string
    {
        return $this->prefix.($data['group'] ?? $data['card'] ?? $key);
    }

    /**
     * @param  Assembly  $assembly
     * @param  array<string, Printing>  $printings
     */
    private function assertAssemblyMembers(array $assembly, array $printings): void
    {
        $members = array_column($assembly['members'], 0);
        $groups = array_map(fn (string $key): string => $this->variantGroupKey($key, $printings[$key]), $members);
        if (count($members) < 2 || count(array_unique($members)) !== count($members) || count(array_unique($groups)) !== count($members)) {
            $this->conflict($this->prefix.$assembly['key'], 'members');
        }
    }

    private function assertCompatibleGroups(): void
    {
        foreach ($this->variantGroups as ['id' => $id, 'printings' => $printings]) {
            $first = array_key_first($printings);
            $shape = $printings[$first];
            foreach ($printings as $key => $peer) {
                if ($peer !== $shape) {
                    $this->conflict($key, 'variant_group_id');
                }
            }

            if ($id === 0) {
                continue;
            }
            $peers = CardPrinting::query()->where('variant_group_id', $id)->where('is_visible', true)
                ->whereNotIn('key', array_keys($printings))->get();
            foreach ($peers as $peer) {
                if ($peer->object_type !== $shape['type'] || $this->signature($this->storedSignature($peer)) !== $shape['parts']) {
                    $this->conflict($first, 'variant_group_id');
                }
            }
        }
    }

    /** @return list<string> */
    private function storedSignature(CardPrinting $printing): array
    {
        if (! $printing->exists) {
            return [];
        }

        return array_values($printing->placements()->where('role', 'rules')->get()
            ->map(static fn (CardPrintingPart $placement): string => $placement->card_part_id.'/'.($placement->fragment_key ?? ''))->all());
    }

    /**
     * @param  list<string>  $parts
     * @return list<string>
     */
    private function signature(array $parts): array
    {
        sort($parts);

        return array_values(array_unique($parts));
    }

    /**
     * @param  Assembly  $data
     * @param  array<string, Card>  $cards
     * @param  array<string, CardPrinting>  $printings
     * @param  array<string, array<string, array<string, CardPrintingPart>>>  $placements
     */
    private function applyAssembly(array $data, array $cards, array $printings, array $placements, int $gameId, string $language): void
    {
        $identity = ['game_id' => $gameId, 'key' => $this->prefix.$data['key']];
        $shape = [
            'type' => 'functional', 'profile' => $data['profile'], 'result_card_id' => $this->id($cards[$data['result']]),
            'custom_slots' => $data['profile'] === 'custom' ? array_keys($data['members']) : [],
        ];
        $assembly = $this->ensure(CardAssembly::class, $identity, [
            ...$shape, 'name' => $data['name'], 'sources' => CardSeedData::sources($data['sources'], $this->languageIds, $language),
            'is_visible' => true,
        ], $shape, ['is_visible' => false]);
        $order = 0;
        foreach ($data['members'] as $slot => [$printing, $face, $part]) {
            $memberShape = ['printing_id' => $this->id($printings[$printing]), 'placement_id' => $this->id($placements[$printing][$face][$part])];
            $this->ensure(CardAssemblyMember::class, ['assembly_id' => $this->id($assembly), 'slot' => $slot], [
                ...$memberShape, 'sort_order' => $order++,
            ], $memberShape);
        }
        $this->applyImage(['assembly_id' => $this->id($assembly)], $this->media[$language][''], $assembly->images()->orderBy('id')->first());
        if ($this->writing && $assembly->wasRecentlyCreated) {
            $this->saveCatalog->handle($assembly, ['is_visible' => true]);
        }
    }

    /**
     * @template T of CardRecord
     *
     * @param  class-string<T>  $type
     * @param  array<string, bool|int|string|null>  $identity
     * @param  Attributes  $data
     * @param  Attributes  $shape
     * @param  Attributes  $initial
     * @return T
     */
    private function ensure(string $type, array $identity, array $data, array $shape = [], array $initial = []): CardRecord
    {
        // An unsaved parent in the preflight cannot have existing children.
        $existing = in_array(0, $identity, true) ? null : $type::query()->where($identity)->first();
        if ($existing !== null) {
            foreach ($shape as $field => $expected) {
                if ($existing->getAttribute($field) !== $expected) {
                    $this->conflict($existing->getTable().'/'.implode('/', $identity), $field);
                }
            }

            $this->compareBaseline($existing, [...$identity, ...$data]);

            return $existing;
        }

        $attributes = [...$identity, ...$data, ...$initial];

        return $this->writing
            ? $this->saveCatalog->handle(new $type, $attributes)
            : new $type($attributes);
    }

    private function id(CardRecord $record): int
    {
        return $record->id ?? 0;
    }

    private function conflict(string $identity, string $field): never
    {
        throw ValidationException::withMessages(['conflict' => "Conflit de catalogue pour $identity ($field)."]);
    }

    /**
     * @param  array<string, int>  $owner
     * @param  MediaAttributes|array{}  $media
     */
    private function applyImage(array $owner, array $media, ?CardImage $existing): void
    {
        if (! $this->writing || $media === []) {
            return;
        }

        $image = $media['image'];
        $attributes = [
            'kind' => 'provided', 'role' => 'overview', 'credit' => null, 'alt_text' => [], 'sources' => [], 'sort_order' => 0,
            ...Arr::only($media, ['kind', 'role', 'credit', 'alt_text', 'sources']),
        ];
        if ($existing === null) {
            $this->saveCatalog->handle(new CardImage, [...$attributes, ...$owner, 'image' => $image]);
        } else {
            $this->recordPreservation($existing, [...$attributes, ...$owner]);
            $this->preserved = $this->preserved || ! $this->images->matchesStoredUpload($existing->image, $image);
        }
    }

    /** @param Attributes $expected */
    private function recordPreservation(CardRecord $record, array $expected): void
    {
        $this->preserved = $this->preserved || ($this->writing && ! $this->matches($record, $expected));
    }

    /** @param Attributes $attributes */
    private function compareBaseline(CardRecord $record, array $attributes): void
    {
        if (! $this->writing || $this->preserved) {
            return;
        }

        $baseline = $record->newInstance($attributes);
        $expected = [];
        foreach (array_diff($baseline->getFillable(), ['lock_version']) as $field) {
            $expected[$field] = $this->attribute($baseline, $field);
        }
        $this->recordPreservation($record, $expected);
    }

    private function hasPreservation(): bool
    {
        return $this->preserved;
    }

    /** @param Attributes $expected */
    private function matches(CardRecord $record, array $expected): bool
    {
        foreach ($expected as $field => $value) {
            if ($this->orderedValue($this->attribute($record, $field)) !== $this->orderedValue($value)) {
                return false;
            }
        }

        return true;
    }

    private function attribute(CardRecord $record, string $field): mixed
    {
        if (method_exists($record, 'isTranslatableAttribute') && $record->isTranslatableAttribute($field)
            && method_exists($record, 'getTranslations')) {
            return $record->getTranslations($field);
        }
        $value = $record->getAttribute($field);

        return $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value;
    }

    private function orderedValue(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }
        if (! array_is_list($value)) {
            ksort($value);
        }

        return array_map($this->orderedValue(...), $value);
    }

    /**
     * @param  Observation  $observation
     * @return Attributes
     */
    private function snapshot(array $observation, int $language): array
    {
        if (isset($observation['snapshot'])) {
            return CardSeedData::snapshot($observation['snapshot'], $this->languageIds);
        }
        $fields = [];
        foreach ($observation['fields'] ?? [] as $field => $value) {
            if (in_array($field, ['name', 'subtitle', 'types', 'attribute'], true)) {
                $value = [['language_id' => $language, 'text' => $value]];
            }
            $fields[$field] = ['status' => 'known', 'value' => $value];
        }
        foreach ($observation['absent'] ?? [] as $field) {
            $fields[$field] = ['status' => 'absent'];
        }

        return ['version' => 1, 'fields' => $fields, 'blocks' => ['status' => $observation['blocks'] ?? 'unknown']];
    }
}

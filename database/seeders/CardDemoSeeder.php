<?php

namespace Database\Seeders;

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
use App\Support\Cards\CardTraitDimensions;
use Illuminate\Database\Connection;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * @phpstan-type DemoSource array{url: string, organization: string, kind: string, accessed_on: string, scope: array{field: string, language_id?: int}}
 * @phpstan-type Attributes array<string, mixed>
 * @phpstan-type Part array{name?: string, subtitle?: string, role?: string, fields?: Attributes, abilities?: array<string, Attributes>}
 * @phpstan-type Definition array{name: string, sources: non-empty-list<DemoSource>, external_references?: list<Attributes>, parts?: array<string, Part>, subtitle?: string, fields?: Attributes, abilities?: array<string, Attributes>}
 * @phpstan-type Observation array{fragment?: string, fields?: array<string, string|int|bool>, absent?: list<string>, blocks?: 'absent'|'unknown'}
 * @phpstan-type Printing array{number: string, rarity?: string, name?: string, card?: string, group?: string, object_type?: string, denominator?: string, namespace?: string, artist?: string, traits?: array<string, string>, sources?: list<DemoSource>, faces?: array<string, array<string, Observation>>, observation?: Observation}
 * @phpstan-type Assembly array{key: string, name: string, profile: string, result: string, members: array<string, array{string, string, string}>, sources: list<DemoSource>}
 * @phpstan-type Batch array{parent: array{string, string, string, string}, definitions: array<string, Definition>, printings: array<string, Printing>, assembly?: Assembly, families?: list<array{string, string}>}
 * @phpstan-type ResolvedBatch array{data: Batch, game: Game, edition: ExpansionEdition}
 */
class CardDemoSeeder extends Seeder
{
    private bool $writing = false;

    public function __construct(private readonly SaveCatalogRecord $saveCatalog) {}

    public function run(): void
    {
        if (! app()->environment('local') && ! (app()->environment('testing') && DB::connection()->getDatabaseName() === 'gamestackr_testing')) {
            throw ValidationException::withMessages(['environment' => 'Le catalogue de démonstration est réservé à l’environnement local et à la base de test dédiée.']);
        }

        /** @var list<Batch> $manifest */
        $manifest = require __DIR__.'/data/cards-demo.php';

        DB::transaction(function (Connection $connection) use ($manifest): void {
            $languages = Language::query()->whereIn(DB::raw('lower(code)'), ['en', 'fr'])->pluck('code');
            CardCopyData::lock($connection, function () use ($manifest): array {
                $batches = $this->resolveParents($manifest);

                return [...array_column($batches, 'edition'), ...$this->publishedRepairs($batches)];
            }, [], array_values($languages->all()));
            $batches = $this->resolveParents($manifest);

            // The catalogue locks keep both passes on the same graph. Resolve all claimed
            // identities and check their compatibility before creating any records or media.
            try {
                foreach ([false, true] as $writing) {
                    $this->writing = $writing;
                    foreach ($batches as ['data' => $data, 'game' => $game, 'edition' => $edition]) {
                        $this->applyBatch($data, $game, $edition);
                    }
                }
            } finally {
                $this->writing = false;
            }
        });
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
            $edition = $expansion?->editions()->whereHas('language', fn ($query) => $query->whereRaw('lower(code) = ?', [$code]))->first();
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
    private function publishedRepairs(array $batches): array
    {
        $repairs = [];
        foreach ($batches as ['data' => $data, 'game' => $game]) {
            $keys = array_map(static fn (string $key): string => 'demo-'.$key, array_keys($data['printings']));
            $printings = $game->cardPrintings()->whereIn('key', $keys)->where('is_visible', true)->with('sides')->get();
            foreach ($printings as $printing) {
                $definition = $data['printings'][substr($printing->key, 5)];
                if ($this->hasMissingSide($printing, array_keys($definition['faces'] ?? ['front' => []]))) {
                    $repairs[] = $printing;
                }
            }
        }

        return $repairs;
    }

    /** @param list<string> $faces */
    private function hasMissingSide(CardPrinting $printing, array $faces): bool
    {
        return array_diff($faces, $printing->sides->pluck('side')->all()) !== [];
    }

    /** @param Batch $data */
    private function applyBatch(array $data, Game $game, ExpansionEdition $edition): void
    {
        $language = $edition->language_id;
        $cards = $parts = $printings = $placements = [];
        foreach ($data['definitions'] as $key => $definition) {
            $card = $cards[$key] = $this->ensure(Card::class, ['game_id' => $game->id, 'key' => 'demo-'.$key], [
                'name' => $definition['name'], 'reference_language_id' => $language, 'is_visible' => true,
                'sources' => $this->scopedSources($definition['sources'], $language),
                'verified_on' => max(array_column($definition['sources'], 'accessed_on')),
                'external_references' => $definition['external_references'] ?? [],
            ], ['reference_language_id' => $language]);
            $partOrder = 0;
            foreach ($definition['parts'] ?? ['main' => $definition] as $partKey => $part) {
                $partRecord = $parts[$key.'/'.$partKey] = $this->ensure(CardPart::class, ['card_id' => $this->id($card), 'key' => 'demo-'.$partKey], [
                    'name' => $part['name'] ?? $definition['name'], 'subtitle' => $part['subtitle'] ?? $definition['subtitle'] ?? null,
                    'role' => $part['role'] ?? 'main', 'characteristics' => $part['fields'] ?? [], 'sort_order' => $partOrder++,
                ]);
                $abilityOrder = 0;
                foreach ($part['abilities'] ?? [] as $abilityKey => $ability) {
                    $this->ensure(CardAbility::class, ['card_part_id' => $this->id($partRecord), 'key' => 'demo-'.$abilityKey], [
                        ...$ability, 'sort_order' => $abilityOrder++,
                    ]);
                }
            }
        }

        foreach ($data['families'] ?? [] as [$first, $second]) {
            [$source, $target] = [min($this->id($cards[$first]), $this->id($cards[$second])), max($this->id($cards[$first]), $this->id($cards[$second]))];
            $this->ensure(CardRelation::class, ['source_card_id' => $source, 'target_card_id' => $target, 'type' => 'mechanical_family'], [
                'sources' => $this->scopedSources([...$data['definitions'][$first]['sources'], ...$data['definitions'][$second]['sources']], $language),
            ]);
        }

        foreach ($data['printings'] as $key => $attributes) {
            $definitionKey = $attributes['card'] ?? $key;
            $definition = $data['definitions'][$definitionKey];
            $faces = $attributes['faces'] ?? ['front' => [$definitionKey.'/main' => $attributes['observation'] ?? []]];
            [$printing, $surfacePlacements] = $this->applyPrinting($key, $attributes, $definition, $faces, $parts, $edition);
            $printings[$key] = $printing;
            $placements[$key] = $surfacePlacements;
        }

        if (isset($data['assembly'])) {
            $this->applyAssembly($data['assembly'], $cards, $printings, $placements, $game->id, $language);
        }
    }

    /**
     * @param  Printing  $data
     * @param  Definition  $definition
     * @param  array<string, array<string, Observation>>  $faces
     * @param  array<string, CardPart>  $parts
     * @return array{CardPrinting, array<string, array<string, CardPrintingPart>>}
     */
    private function applyPrinting(string $key, array $data, array $definition, array $faces, array $parts, ExpansionEdition $edition): array
    {
        $gameId = $edition->game_id;
        $language = $edition->language_id;
        $name = $data['name'] ?? $definition['name'];
        $sources = $this->scopedSources($data['sources'] ?? $definition['sources'], $language);
        $group = $this->ensure(CardVariantGroup::class, ['game_id' => $gameId, 'key' => 'demo-'.($data['group'] ?? $data['card'] ?? $key)], ['name' => $definition['name']]);
        $identity = ['game_id' => $gameId, 'key' => 'demo-'.$key];
        $shape = ['variant_group_id' => $this->id($group), 'object_type' => $data['object_type'] ?? 'card', 'language_mode' => 'known'];
        $printing = $this->ensure(CardPrinting::class, $identity, [...$shape, 'name' => $name, 'sources' => $sources], $shape);
        $printingId = $this->id($printing);
        $primaryLanguage = ! $printing->languages()->where('is_primary', true)->exists();
        $this->ensure(CardPrintingLanguage::class, ['printing_id' => $printingId, 'language_id' => $language], ['is_primary' => $primaryLanguage]);
        $this->ensure(CardCatalogEntry::class, ['printing_id' => $printingId, 'edition_id' => $edition->id], ['is_visible' => true]);
        $reference = ['type' => 'collector-number', 'value' => $data['number'], 'namespace' => $data['namespace'] ?? null, 'denominator' => $data['denominator'] ?? null];
        if (! $printing->references()->where('is_primary', true)->exists()) {
            $this->ensure(CardReference::class, ['printing_id' => $printingId, ...$reference], ['is_primary' => true]);
        }
        $traits = isset($data['rarity']) ? ['rarity' => $data['rarity'], ...($data['traits'] ?? [])] : ($data['traits'] ?? []);
        $this->applyTraits($printing, $traits, $gameId);

        $restoreVisibility = $this->writing && $printing->is_visible && $this->hasMissingSide($printing, array_keys($faces));
        if ($restoreVisibility) {
            // A new side has no default state until its children are saved.
            $printing = $this->saveCatalog->handle($printing, ['is_visible' => false]);
        }

        $placements = [];
        foreach ($faces as $face => $faceParts) {
            $side = $this->ensure(CardPrintingSide::class, ['printing_id' => $printingId, 'side' => $face], [
                'illustration_credit' => $face === 'front' || $key === 'luke-skywalker' ? ($data['artist'] ?? null) : null,
            ]);
            $sideId = $this->id($side);
            $state = $this->ensure(CardPrintingState::class, ['side_id' => $sideId, 'key' => 'demo-standard'], [
                'is_default' => ! $side->states()->where('is_default', true)->exists(),
            ]);
            $order = 0;
            foreach ($faceParts as $partKey => $observation) {
                [$cardKey, $ruleKey] = explode('/', $partKey, 2);
                $fragment = $observation['fragment'] ?? null;
                $placementIdentity = ['state_id' => $this->id($state), 'key' => 'demo-'.$cardKey.'-'.($fragment ?? $ruleKey)];
                $partShape = ['card_part_id' => $this->id($parts[$partKey]), 'role' => 'rules', 'fragment_key' => $fragment];
                $placements[$face][$partKey] = $this->ensure(CardPrintingPart::class, $placementIdentity, [
                    ...$partShape, 'sort_order' => $order++, 'printed_snapshot' => $this->snapshot($observation, $language),
                ], $partShape);
            }
            $hasImage = $printing->images()->where(function ($query) use ($sideId, $face): void {
                $query->where('side_id', $sideId);
                if ($face === 'front') {
                    $query->orWhereNull('side_id');
                }
            })->exists();
            if (! $hasImage) {
                $this->saveImage(['printing_id' => $printingId, 'side_id' => $sideId, 'state_id' => $this->id($state)]);
            }
        }

        if (! $this->writing) {
            $this->assertCompatibleGroup($printing, $group, $placements, $key);
        } elseif ($restoreVisibility || $printing->wasRecentlyCreated) {
            $printing = $this->saveCatalog->handle($printing, ['is_visible' => true]);
        }

        return [$printing, $placements];
    }

    /** @param array<string, string> $traits */
    private function applyTraits(CardPrinting $printing, array $traits, int $gameId): void
    {
        foreach ($traits as $dimension => $name) {
            if (! CardTraitDimensions::all()[$dimension]['multiple']
                && $printing->traits()->whereNull('side_id')->where('dimension', $dimension)->exists()) {
                continue;
            }
            $term = $this->ensure(CardTraitTerm::class, ['game_id' => $gameId, 'dimension' => $dimension, 'key' => 'demo-'.Str::slug($name)], ['name' => $name]);
            $this->ensure(CardPrintingTrait::class, ['printing_id' => $this->id($printing), 'side_id' => null, 'term_id' => $this->id($term)], []);
        }
    }

    /** @param array<string, array<string, CardPrintingPart>> $placements */
    private function assertCompatibleGroup(CardPrinting $printing, CardVariantGroup $group, array $placements, string $key): void
    {
        if (! $group->exists || ($printing->exists && ! $printing->is_visible)) {
            return;
        }
        $projected = $printing->placements()->where('role', 'rules')->get()->all();
        foreach ($placements as $face) {
            array_push($projected, ...array_values($face));
        }
        $signature = $this->signature($projected);
        $peers = CardPrinting::query()->where('variant_group_id', $group->id)->where('is_visible', true)
            ->whereKeyNot($this->id($printing))->with('placements')->get();
        foreach ($peers as $peer) {
            if ($peer->object_type !== $printing->object_type || $this->signature($peer->placements->all()) !== $signature) {
                $this->conflict('demo-'.$key, 'variant_group_id');
            }
        }
    }

    /**
     * @param  array<int, CardPrintingPart>  $placements
     * @return list<string>
     */
    private function signature(array $placements): array
    {
        $signature = [];
        foreach ($placements as $placement) {
            if ($placement->role === 'rules') {
                $signature[] = $placement->card_part_id.'/'.($placement->fragment_key ?? '');
            }
        }
        sort($signature);

        return array_values(array_unique($signature));
    }

    /**
     * @param  Assembly  $data
     * @param  array<string, Card>  $cards
     * @param  array<string, CardPrinting>  $printings
     * @param  array<string, array<string, array<string, CardPrintingPart>>>  $placements
     */
    private function applyAssembly(array $data, array $cards, array $printings, array $placements, int $gameId, int $language): void
    {
        $identity = ['game_id' => $gameId, 'key' => 'demo-'.$data['key']];
        $shape = [
            'type' => 'functional', 'profile' => $data['profile'], 'result_card_id' => $this->id($cards[$data['result']]),
            'custom_slots' => $data['profile'] === 'custom' ? array_keys($data['members']) : [],
        ];
        $assembly = $this->ensure(CardAssembly::class, $identity, [
            ...$shape, 'name' => $data['name'], 'sources' => $this->scopedSources($data['sources'], $language),
        ], $shape);
        $order = 0;
        foreach ($data['members'] as $slot => [$printing, $face, $part]) {
            $memberShape = ['printing_id' => $this->id($printings[$printing]), 'placement_id' => $this->id($placements[$printing][$face][$part])];
            $this->ensure(CardAssemblyMember::class, ['assembly_id' => $this->id($assembly), 'slot' => $slot], [
                ...$memberShape, 'sort_order' => $order++,
            ], $memberShape);
        }
        if (! $assembly->images()->exists()) {
            $this->saveImage(['assembly_id' => $this->id($assembly)]);
        }
        if ($this->writing && $assembly->wasRecentlyCreated) {
            $this->saveCatalog->handle($assembly, ['is_visible' => true]);
        }
    }

    /**
     * @template T of CardRecord
     *
     * @param  class-string<T>  $type
     * @param  array<string, int|string|null>  $identity
     * @param  Attributes  $data
     * @param  Attributes  $shape
     * @return T
     */
    private function ensure(string $type, array $identity, array $data, array $shape = []): CardRecord
    {
        // An unsaved parent in the preflight cannot have existing children.
        $existing = in_array(0, $identity, true) ? null : $type::query()->where($identity)->first();
        if ($existing !== null) {
            foreach ($shape as $field => $expected) {
                if ($existing->getAttribute($field) !== $expected) {
                    $this->conflict($existing->getTable().'/'.implode('/', $identity), $field);
                }
            }

            return $existing;
        }

        return $this->writing
            ? $this->saveCatalog->handle(new $type, [...$identity, ...$data])
            : new $type([...$identity, ...$data]);
    }

    private function id(CardRecord $record): int
    {
        return $record->id ?? 0;
    }

    private function conflict(string $identity, string $field): never
    {
        throw ValidationException::withMessages(['conflict' => "Conflit de démonstration pour $identity ($field)."]);
    }

    /** @param array<string, int> $owner */
    private function saveImage(array $owner): void
    {
        if ($this->writing) {
            $this->saveCatalog->handle(new CardImage, [
                ...$owner, 'image' => new UploadedFile(resource_path('images/cards-demo/placeholder.svg'), 'placeholder.svg', test: true),
                'kind' => 'demonstration', 'role' => 'demo-overview',
                'alt_text' => ['fr' => 'Visuel de démonstration', 'en' => 'Demonstration image'],
            ]);
        }
    }

    /**
     * @param  list<DemoSource>  $sources
     * @return list<DemoSource>
     */
    private function scopedSources(array $sources, int $language): array
    {
        return array_map(static function (array $source) use ($language): array {
            $source['scope']['language_id'] = $language;

            return $source;
        }, $sources);
    }

    /**
     * @param  Observation  $observation
     * @return Attributes
     */
    private function snapshot(array $observation, int $language): array
    {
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

<?php

namespace App\Support\Cards;

use App\Models\Card;
use App\Models\CardAbility;
use App\Models\CardAssembly;
use App\Models\CardAssemblyMember;
use App\Models\CardCatalogEntry;
use App\Models\CardDistribution;
use App\Models\CardImage;
use App\Models\CardPart;
use App\Models\CardPrinting;
use App\Models\CardPrintingLanguage;
use App\Models\CardPrintingPart;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingState;
use App\Models\CardPrintingTrait;
use App\Models\CardReference;
use App\Models\Language;
use App\Models\Market;
use App\Services\CatalogImages;
use App\Support\Catalog\CatalogPresentation;
use App\Support\Catalog\CatalogRules;
use App\Support\Catalog\PublicCatalogPresentation;
use App\Support\Localization\LocalizedRoutes;
use App\Support\Localization\TranslatedContent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @phpstan-import-type Source from CardStructuredData
 * @phpstan-import-type CostComponent from CardStructuredData
 * @phpstan-import-type ProfileValue from CardStructuredData
 * @phpstan-import-type Measure from CardStructuredData
 * @phpstan-import-type Property from CardStructuredData
 * @phpstan-import-type PrintedField from CardStructuredData
 * @phpstan-import-type PrintedText from CardStructuredData
 * @phpstan-import-type PrintedTextObservation from CardStructuredData
 * @phpstan-import-type ResolvedSelection from CardViewSelection
 *
 * @phpstan-type LocalizedText array{value: ?string, language: ?string, fallback: bool}
 * @phpstan-type PublicSource array{url: string, organization: string, kind: string, accessedOn: string, scope: ?array{field: ?string, language: ?string, market: ?string, period: ?string}}
 * @phpstan-type SourceScopes array{languages: array<int, string>, markets: array<int, string>}
 * @phpstan-type PublicImage array{url: string, alt: string, credit: ?string, kind: string}
 * @phpstan-type PrintingSummary array{key: string, url: string, title: LocalizedText, mainReference: ?string, languages: array<int, array{code: string, name: string, isPrimary: bool}>, traits: list<array{dimension: string, key: string, name: string}>, image: ?PublicImage}
 */
final class PublicCardPresentation
{
    public function __construct(private PublicCards $cards, private CardProfileRegistry $profiles) {}

    /** @return PrintingSummary */
    public function summary(CardPrinting $printing, string $locale): array
    {
        $printing->loadMissing(PublicCards::summaryRelations());
        $title = self::text($printing, 'display_name', $locale);
        $side = $printing->sides->first();
        $media = $side === null ? null : $this->stateImages($printing, CardViewSelection::defaultState($side))->first();
        $mainReference = $printing->references->first();

        return [
            'key' => $printing->key,
            'url' => LocalizedRoutes::url('games.cards.show', ['game' => $printing->game->slug, 'printingKey' => $printing->key], $locale),
            'title' => $title,
            'mainReference' => $mainReference === null ? null : $mainReference->value.($mainReference->denominator === null ? '' : '/'.$mainReference->denominator),
            'languages' => $printing->languages->map(fn (CardPrintingLanguage $language): array => [
                ...PublicCatalogPresentation::language($language->language), 'isPrimary' => $language->is_primary,
            ])->all(),
            'traits' => $side === null ? [] : $this->traits($printing, $side, $locale),
            'image' => $media === null ? null : $this->image($media, $locale, $title['value']),
        ];
    }

    /** @return array{selected: ResolvedSelection, ...} */
    public function detail(CardPrinting $printing, CardViewSelection $selection, string $locale): array
    {
        $profile = $this->profiles->forGame($printing->game);
        $summary = $this->summary($printing, $locale);
        $placements = $printing->sides
            ->flatMap(fn (CardPrintingSide $side) => $side->states->flatMap(fn (CardPrintingState $state) => $state->placements));
        $references = $placements->map(fn (CardPrintingPart $placement) => $placement->part->card)->unique('id')->values();
        $rules = $placements->whereStrict('role', 'rules')->map(fn (CardPrintingPart $placement): int => $placement->part->card_id)->unique();
        $assemblies = $this->cards->assemblies($printing);
        $relations = $this->cards->printingRelations($printing);
        $distributions = $printing->catalogEntries->flatMap(fn (CardCatalogEntry $entry) => $entry->distributions);
        /** @var list<Source> $sources */
        $sources = [
            ...$printing->sources,
            ...$references->flatMap(fn (Card $card) => $card->sources)->all(),
            ...$printing->images->flatMap(fn (CardImage $image) => $image->sources)->all(),
            ...$assemblies->flatMap(fn (CardAssembly $assembly) => [
                ...$assembly->sources,
                ...($assembly->resultCard->sources ?? []),
                ...$assembly->images->flatMap(fn (CardImage $image) => $image->sources)->all(),
            ])->all(),
        ];
        $scopes = $this->sourceScopes([
            ...$sources,
            ...$distributions->flatMap(fn (CardDistribution $distribution) => $distribution->sources)->all(),
            ...array_merge(...array_map(static fn (array $relation) => $relation['relation']->sources, $relations)),
        ]);
        $languages = $printing->languages->mapWithKeys(fn (CardPrintingLanguage $declaration) => [
            $declaration->language_id => CatalogRules::languageCode($declaration->language->code),
        ])->all();

        return [
            ...$summary,
            'profileKey' => $profile->key,
            'printingDetails' => [
                'objectType' => $printing->object_type,
                'languageMode' => $printing->language_mode,
                'widthMm' => $printing->width_mm,
                'heightMm' => $printing->height_mm,
                'material' => $printing->material,
                'printQuantity' => $printing->print_quantity,
                'notes' => $printing->notes,
            ],
            'references' => $printing->references->map($this->referenceNumber(...))->all(),
            'surfaces' => $printing->sides->map(fn (CardPrintingSide $side) => $this->surface($printing, $side, $profile, $locale, $languages))->all(),
            'selected' => $selection->toArray($assemblies),
            'variants' => $this->cards->variants($printing)->map(fn (CardPrinting $variant): array => [
                'printing' => $this->summary($variant, $locale),
                'editions' => $variant->catalogEntries->map(fn (CardCatalogEntry $entry): array => $this->editionLink($variant, $entry, $locale))->all(),
            ])->all(),
            'mechanicalFamily' => $this->cards->mechanicalFamily($printing, array_values($rules->all()))
                ->map(fn (CardPrinting $relative) => $this->summary($relative, $locale))->all(),
            'catalogEntries' => $printing->catalogEntries->map(fn (CardCatalogEntry $entry): array => [
                ...$this->editionLink($printing, $entry, $locale),
                'distributions' => $entry->distributions->map(fn (CardDistribution $distribution) => $this->distribution($distribution, $locale, $scopes))->all(),
            ])->all(),
            'assemblies' => $assemblies->map(fn (CardAssembly $assembly) => $this->assembly($assembly, $profile, $locale))->all(),
            'printingRelations' => array_map(fn (array $link): array => [
                'type' => $link['relation']->type,
                'printing' => $this->summary($link['printing'], $locale),
                'notes' => $link['relation']->notes,
                'sources' => $this->sources($link['relation']->sources, $scopes),
            ], $relations),
            'sources' => $this->sources($sources, $scopes),
        ];
    }

    /** @return array<string, mixed> */
    private function referenceNumber(CardReference $reference): array
    {
        $placement = $reference->placement;

        return [
            'type' => $reference->type, 'namespace' => $reference->namespace, 'value' => $reference->value,
            'denominator' => $reference->denominator, 'isPrimary' => $reference->is_primary,
            'placement' => $placement === null ? null : [
                'sideKey' => $placement->side->side, 'stateKey' => $placement->state->key, 'placementKey' => $placement->key,
            ],
        ];
    }

    /** @return list<array{dimension: string, key: string, name: string}> */
    private function traits(CardPrinting $printing, CardPrintingSide $side, string $locale): array
    {
        return array_values($side->effectiveTraits($printing->traits)->sortBy(['dimension', 'term.sort_order', 'term.key'])
            ->map(fn (CardPrintingTrait $trait): array => [
                'dimension' => $trait->dimension, 'key' => $trait->term->key,
                'name' => CatalogPresentation::displayName($trait->term, $locale)['name'],
            ])->all());
    }

    /** @return Collection<int, CardImage> */
    private function stateImages(CardPrinting $printing, CardPrintingState $state): Collection
    {
        return $printing->images->filter(fn (CardImage $image): bool => ($image->side_id === null || $image->side_id === $state->side_id)
            && ($image->state_id === null || $image->state_id === $state->id))->values();
    }

    /** @return PublicImage */
    private function image(CardImage $image, string $locale, ?string $fallback): array
    {
        return [
            'url' => CatalogImages::disk()->url($image->image),
            'alt' => self::text($image, 'alt_text', $locale)['value'] ?? $fallback ?? '',
            'credit' => $image->credit,
            'kind' => $image->kind,
        ];
    }

    /**
     * @param  array<int, string>  $languages
     * @return array<string, mixed>
     */
    private function surface(CardPrinting $printing, CardPrintingSide $side, CardProfile $profile, string $locale, array $languages): array
    {
        return [
            'key' => $side->side,
            'label' => self::text($side, 'display_name', $locale)['value'] ?? __('catalog.public-cards.'.$side->side, locale: $locale),
            'illustrationCredit' => $side->illustration_credit,
            'traits' => $this->traits($printing, $side, $locale),
            'states' => $side->states->map(fn (CardPrintingState $state): array => [
                'key' => $state->key,
                'label' => self::text($state, 'display_name', $locale),
                'isDefault' => $state->is_default,
                'images' => $this->stateImages($printing, $state)->map(fn (CardImage $image): array => $this->image($image, $locale, self::text($printing, 'display_name', $locale)['value']))->all(),
                'placements' => $state->placements->map(fn (CardPrintingPart $placement): array => [
                    'key' => $placement->key, 'fragmentKey' => $placement->fragment_key, 'role' => $placement->role,
                    'reference' => $this->referencePart($placement->part, $profile, $locale),
                    'printedSnapshot' => $this->snapshot($placement, $languages),
                ])->all(),
            ])->all(),
        ];
    }

    /** @return array<string, mixed> */
    private function referencePart(CardPart $part, CardProfile $profile, string $locale): array
    {
        $card = $part->card;
        $referenceLanguage = CatalogRules::languageCode($card->referenceLanguage->code);
        $fields = [];
        foreach ($profile->fields as $key => $field) {
            if (! array_key_exists($key, $part->characteristics)) {
                continue;
            }
            $value = $part->characteristics[$key];
            $kind = $field['kind'];
            /** @var list<CostComponent>|null $cost */
            $cost = $kind === 'cost' ? $value : null;
            $fields[] = [
                'key' => $key,
                'label' => __($field['label_key'], locale: $locale),
                'value' => $value === null || $kind === 'cost' ? null : $this->fieldValue($kind, $value, $locale),
                'language' => $value !== null && in_array($kind, ['text', 'terms', 'measures', 'properties'], true) ? $referenceLanguage : null,
                'cost' => $cost === null ? null : self::cost($cost),
            ];
        }

        return [
            'name' => self::text($part, 'display_name', $locale, $referenceLanguage),
            'subtitle' => [
                'value' => $part->subtitle,
                'language' => $part->subtitle === null ? null : $referenceLanguage,
                'fallback' => $part->subtitle !== null && $referenceLanguage !== CatalogRules::languageCode($locale),
            ],
            'description' => self::text($card, 'description', $locale, $referenceLanguage),
            'verifiedOn' => $card->verified_on?->format('Y-m-d'),
            'externalReferences' => array_map(static fn (array $reference): array => [
                'kind' => $reference['kind'], 'identifier' => $reference['identifier'], 'url' => self::httpUrl($reference['url'] ?? null),
            ], $card->external_references),
            'flavorText' => self::text($part, 'flavor_text', $locale, $referenceLanguage),
            'fields' => $fields,
            'abilities' => $part->abilities->map(fn (CardAbility $ability): array => [
                'key' => $ability->key, 'kind' => $ability->kind,
                'title' => self::text($ability, 'display_name', $locale, $referenceLanguage),
                'text' => self::text($ability, 'text', $locale, $referenceLanguage),
                'cost' => self::cost($ability->cost),
                'value' => $ability->value,
            ])->all(),
        ];
    }

    /** @param ProfileValue $value */
    private function fieldValue(string $kind, mixed $value, string $locale): string
    {
        if (is_bool($value)) {
            return __('catalog.cards.'.($value ? 'yes' : 'no'), locale: $locale);
        }
        if (! is_array($value)) {
            return (string) $value;
        }

        if ($kind === 'measures') {
            /** @var list<Measure> $value */
            return implode(' · ', array_map(static fn (array $entry) => $entry['type'].' '.$entry['value'], $value));
        }
        if ($kind === 'properties') {
            /** @var list<Property> $value */
            return implode(' · ', array_map(static fn (array $entry) => $entry['label'].' '.$entry['value'].(isset($entry['unit']) ? ' '.$entry['unit'] : ''), $value));
        }

        /** @var list<string> $value */
        return implode(' · ', $value);
    }

    /**
     * @param  list<CostComponent>  $components
     * @return list<array{kind: string, symbol: string, quantity: ?string, condition: ?string}>
     */
    private static function cost(array $components): array
    {
        return array_map(static fn (array $item) => [
            'kind' => $item['kind'], 'symbol' => $item['symbol'], 'quantity' => $item['quantity'], 'condition' => $item['condition'] ?? null,
        ], $components);
    }

    /**
     * @param  array<int, string>  $languages
     * @return array<string, mixed>
     */
    private function snapshot(CardPrintingPart $placement, array $languages): array
    {
        $stored = $placement->printed_snapshot;
        $fields = [];
        foreach ($stored['fields'] as $key => $observation) {
            $fields[$key] = $observation['status'] === 'known'
                ? ['status' => 'known', 'value' => $this->printedValue($observation['value'], $languages)]
                : ['status' => $observation['status']];
        }
        $blocks = $stored['blocks'];
        if ($blocks['status'] === 'known') {
            $blocks = ['status' => 'known', 'value' => array_map(fn (array $block): array => [
                'kind' => $block['kind'],
                'title' => $this->textObservation($block['title'], $languages),
                'text' => $this->textObservation($block['text'], $languages),
                'cost' => $block['cost']['status'] === 'known' ? ['status' => 'known', 'value' => self::cost($block['cost']['value'])] : ['status' => $block['cost']['status']],
                'value' => $block['value']['status'] === 'known' ? ['status' => 'known', 'value' => $block['value']['value']] : ['status' => $block['value']['status']],
            ], $blocks['value'])];
        }

        return ['version' => 1, 'fields' => (object) $fields, 'blocks' => $blocks];
    }

    /**
     * @param  PrintedField  $value
     * @param  array<int, string>  $languages
     */
    private function printedValue(mixed $value, array $languages): mixed
    {
        if (! is_array($value) || $value === []) {
            return $value;
        }
        if (array_key_exists('language_id', $value[0])) {
            /** @var PrintedText $value */
            return $this->printedText($value, $languages);
        }
        if (isset($value[0]['symbol'])) {
            /** @var list<CostComponent> $value */
            return self::cost($value);
        }
        if (isset($value[0]['type'])) {
            /** @var list<Measure> $value */
            return array_map(static fn (array $entry) => ['type' => $entry['type'], 'value' => $entry['value']], $value);
        }

        /** @var list<Property> $value */
        return array_map(static fn (array $entry) => ['label' => $entry['label'], 'value' => $entry['value'], 'unit' => $entry['unit'] ?? null], $value);
    }

    /**
     * @param  PrintedTextObservation  $observation
     * @param  array<int, string>  $languages
     * @return array<string, mixed>
     */
    private function textObservation(array $observation, array $languages): array
    {
        return $observation['status'] === 'known'
            ? ['status' => 'known', 'value' => $this->printedText($observation['value'], $languages)]
            : ['status' => $observation['status']];
    }

    /**
     * @param  PrintedText  $text
     * @param  array<int, string>  $languages
     * @return list<array{language: ?string, text: string}>
     */
    private function printedText(array $text, array $languages): array
    {
        return array_map(static fn (array $entry): array => [
            'language' => $entry['language_id'] === null ? null : ($languages[$entry['language_id']] ?? null),
            'text' => $entry['text'],
        ], $text);
    }

    /** @return array<string, mixed> */
    private function editionLink(CardPrinting $printing, CardCatalogEntry $entry, string $locale): array
    {
        $edition = $entry->edition;
        $expansion = $edition->expansion;
        $language = PublicCatalogPresentation::language($edition->language);

        return [
            'name' => $edition->name,
            'language' => $language,
            'expansionTitle' => self::text($expansion, 'display_name', $locale),
            'url' => LocalizedRoutes::url('games.expansions.show', [
                'game' => $printing->game->slug, 'catalogKey' => $expansion->catalog->key,
                'expansionKey' => $expansion->key, 'edition' => $language['code'],
            ], $locale),
        ];
    }

    /**
     * @param  SourceScopes  $scopes
     * @return array<string, mixed>
     */
    private function distribution(CardDistribution $distribution, string $locale, array $scopes): array
    {
        $release = $distribution->release;
        $market = $release->market ?? $distribution->market;
        $period = $release === null
            ? ['value' => $distribution->announced_period, 'language' => null, 'fallback' => false]
            : self::text($release, 'announced_period', $locale);

        return [
            'market' => $market === null ? null : ['key' => $market->key, 'name' => CatalogPresentation::displayName($market, $locale)['name']],
            'channel' => $release->channel ?? $distribution->channel,
            'releasedOn' => ($release->released_on ?? $distribution->released_on)?->format('Y-m-d'),
            'announcedPeriod' => $period,
            'status' => $release?->status,
            'product' => $distribution->product,
            'notes' => $distribution->notes,
            'sourceUrl' => self::httpUrl($release?->source_url),
            'sources' => $this->sources($distribution->sources, $scopes),
        ];
    }

    /** @return array<string, mixed> */
    private function assembly(CardAssembly $assembly, CardProfile $profile, string $locale): array
    {
        $title = self::text($assembly, 'display_name', $locale);
        $result = $assembly->resultCard;

        return [
            'key' => $assembly->key,
            'title' => $title,
            'kind' => $assembly->type,
            'result' => $result?->parts->map(fn (CardPart $part): array => $this->referencePart($part->setRelation('card', $result), $profile, $locale))->all() ?? [],
            'images' => $assembly->images->map(fn (CardImage $image): array => $this->image($image, $locale, $title['value']))->all(),
            'members' => $assembly->members->map(fn (CardAssemblyMember $member): array => $this->assemblyMember($member, $locale))->all(),
        ];
    }

    /** @return array{slot: string, orientation: int, printing: PrintingSummary, placement: array{url: string, image: ?PublicImage}|null} */
    private function assemblyMember(CardAssemblyMember $member, string $locale): array
    {
        $printing = $member->printing;
        $summary = $this->summary($printing, $locale);
        $placement = $member->placement;
        $side = $placement === null ? null : $printing->sides->find($placement->side_id);
        $state = $placement === null ? null : $side?->states->find($placement->state_id);
        $view = null;
        if ($placement !== null && $side !== null && $state !== null) {
            $image = $this->stateImages($printing, $state)->firstWhere('state_id', '===', $state->id);
            $view = [
                'url' => LocalizedRoutes::url('games.cards.show', [
                    'game' => $printing->game->slug, 'printingKey' => $printing->key,
                    'part' => $placement->key, 'side' => $side->side, 'state' => $state->key,
                ], $locale),
                'image' => $image === null ? null : $this->image($image, $locale, $summary['title']['value']),
            ];
        }

        return ['slot' => $member->slot, 'orientation' => $member->orientation, 'printing' => $summary, 'placement' => $view];
    }

    /**
     * @param  list<array{scope?: array{language_id?: int, market_id?: int}}>  $sources
     * @return SourceScopes
     */
    private function sourceScopes(array $sources): array
    {
        $scopes = array_column($sources, 'scope');
        $languageIds = array_unique(array_column($scopes, 'language_id'));
        $marketIds = array_unique(array_column($scopes, 'market_id'));
        $languages = $languageIds === [] ? [] : Language::query()->whereKey($languageIds)->get(['id', 'code'])
            ->mapWithKeys(fn (Language $language) => [$language->id => CatalogRules::languageCode($language->code)])->all();
        $markets = $marketIds === [] ? [] : Market::query()->whereKey($marketIds)->pluck('key', 'id')->all();

        return ['languages' => $languages, 'markets' => $markets];
    }

    /**
     * @param  list<Source>  $sources
     * @param  SourceScopes  $scopes
     * @return list<PublicSource>
     */
    private function sources(array $sources, array $scopes): array
    {
        $public = [];
        foreach ($sources as $source) {
            $url = self::httpUrl($source['url']);
            if ($url === null) {
                continue;
            }
            $scope = $source['scope'] ?? null;
            // Older data may contain an unknown market. Do not publish that evidence worldwide.
            if (isset($scope['market_id']) && ! isset($scopes['markets'][$scope['market_id']])) {
                continue;
            }
            $value = [
                'url' => $url, 'organization' => $source['organization'], 'kind' => $source['kind'], 'accessedOn' => $source['accessed_on'],
                'scope' => $scope === null ? null : [
                    'field' => $scope['field'] ?? null,
                    'language' => isset($scope['language_id']) ? ($scopes['languages'][$scope['language_id']] ?? null) : null,
                    'market' => isset($scope['market_id']) ? $scopes['markets'][$scope['market_id']] : null,
                    'period' => $scope['period'] ?? null,
                ],
            ];
            $public[json_encode($value, JSON_THROW_ON_ERROR)] = $value;
        }

        return array_values($public);
    }

    private static function httpUrl(?string $url): ?string
    {
        return $url !== null && Str::isUrl($url, ['http', 'https']) ? $url : null;
    }

    /** @return LocalizedText */
    private static function text(Model $record, string $field, string $locale, ?string $referenceLanguage = null): array
    {
        $text = TranslatedContent::field($record, $field, $locale);
        $language = $text['value'] === null ? null : ($text['locale'] ?? $referenceLanguage);

        return [
            'value' => $text['value'],
            'language' => $language,
            'fallback' => $text['value'] !== null && ($language === null ? $text['fallback'] : $language !== CatalogRules::languageCode($locale)),
        ];
    }
}

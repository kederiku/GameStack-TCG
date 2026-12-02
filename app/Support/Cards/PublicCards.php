<?php

namespace App\Support\Cards;

use App\Models\CardAssembly;
use App\Models\CardAssemblyMember;
use App\Models\CardCatalogEntry;
use App\Models\CardPrinting;
use App\Models\CardPrintingRelation;
use App\Models\CardPrintingSide;
use App\Models\CardPrintingTrait;
use App\Models\CardReference;
use App\Models\CardRelation;
use App\Models\CardTraitTerm;
use App\Models\ExpansionEdition;
use App\Models\Game;
use App\Models\Language;
use App\Support\Catalog\CatalogPresentation;
use App\Support\Catalog\CatalogRules;
use App\Support\Catalog\PublicCatalogPresentation;
use App\Support\Localization\LocalizedRoutes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

final class PublicCards
{
    private const PER_PAGE = 36;

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, CardPrinting>
     */
    public function forEdition(ExpansionEdition $edition, array $filters): LengthAwarePaginator
    {
        return $this->paginateEdition($edition, $this->filters($edition, $filters));
    }

    /**
     * @param  array{q: string, cardLanguage: ?string, rarity: ?string, finish: ?string, cardSort: 'catalog'|'name', cardPage: int}  $filters
     * @return LengthAwarePaginator<int, CardPrinting>
     */
    public function paginateEdition(ExpansionEdition $edition, array $filters): LengthAwarePaginator
    {
        $locale = LocalizedRoutes::locale(request());
        $query = $this->editionPrintings($edition);
        if ($filters['q'] !== '') {
            $this->search($query, $filters['q']);
        }
        if ($filters['cardLanguage'] !== null) {
            $query->whereHas('languages.language', fn (Builder $language) => $language->whereRaw('lower(code) = ?', [strtolower($filters['cardLanguage'])]));
        }
        foreach (['rarity', 'finish'] as $dimension) {
            if ($filters[$dimension] !== null) {
                $query->whereHas('traits', fn (Builder $traits) => $this->effectiveTraits($traits, $dimension)
                    ->whereHas('term', fn (Builder $terms) => $terms->where('key', $filters[$dimension])));
            }
        }

        $total = (clone $query)->count();
        $page = min(max(1, (int) ceil($total / self::PER_PAGE)), $filters['cardPage']);
        if ($filters['cardSort'] === 'name') {
            $query->orderBy(CatalogPresentation::nameForQuery($query->getModel(), $locale));
        } else {
            $this->catalogOrder($query, $edition);
        }

        return $query->orderBy('key')->with(self::summaryRelations())->paginate(
            self::PER_PAGE, pageName: 'cardPage', page: $page, total: $total,
        );
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array{q: string, cardLanguage: ?string, rarity: ?string, finish: ?string, cardSort: 'catalog'|'name', cardPage: int}
     */
    public function filters(?ExpansionEdition $edition, array $query): array
    {
        $term = fn (string $dimension) => CardViewSelection::key($query[$dimension] ?? null);
        $rarity = $term('rarity');
        $finish = $term('finish');
        $validTerms = $edition === null || ($rarity === null && $finish === null) ? collect() : CardTraitTerm::query()
            ->where('game_id', $edition->game_id)->where(function (Builder $query) use ($rarity, $finish): void {
                $query->where(['dimension' => 'rarity', 'key' => $rarity])
                    ->orWhere(fn (Builder $term) => $term->where(['dimension' => 'finish', 'key' => $finish]));
            })->pluck('key', 'dimension');
        $language = $query['cardLanguage'] ?? null;
        $page = $query['cardPage'] ?? 1;
        $search = is_string($query['q'] ?? null) ? Str::trim($query['q']) : '';

        return [
            'q' => Str::trim(mb_substr($search, 0, 150)),
            'cardLanguage' => is_string($language) && strlen($language) <= 255 && CatalogRules::validLanguageCode($language)
                ? CatalogRules::languageCode($language)
                : null,
            'rarity' => $validTerms->get('rarity') === $rarity ? $rarity : null,
            'finish' => $validTerms->get('finish') === $finish ? $finish : null,
            'cardSort' => ($query['cardSort'] ?? null) === 'name' ? 'name' : 'catalog',
            'cardPage' => is_int($page) || (is_string($page) && ctype_digit($page)) ? max(1, (int) $page) : 1,
        ];
    }

    /**
     * @return array{languages: list<array{code: string, name: string}>, rarities: list<array{key: string, name: string}>, finishes: list<array{key: string, name: string}>, filterable: array{language: bool, rarity: bool, finish: bool}}
     */
    public function facets(ExpansionEdition $edition, string $locale): array
    {
        $ids = $this->editionPrintings($edition)->select('card_printings.id')->toBase();
        $languageIds = $edition->getConnection()->table('card_printing_languages')->whereIn('printing_id', $ids)->select('language_id');
        $languages = Language::query()->whereIn('id', $languageIds)->orderBy('code')->get();
        $assignments = CardPrintingTrait::query()->select('term_id')->whereIn('printing_id', $ids)
            ->where(fn (Builder $traits) => $traits
                ->where(fn (Builder $rarities) => $this->effectiveTraits($rarities, 'rarity'))
                ->orWhere('card_printing_traits.dimension', 'finish'));
        $terms = CardTraitTerm::query()->whereIn('id', $assignments->toBase())->orderBy('sort_order')->orderBy('key')->get();
        $facet = static fn (CardTraitTerm $term): array => ['key' => $term->key, 'name' => CatalogPresentation::displayName($term, $locale)['name']];
        // A sole value is still useful if it excludes unspecified printings.
        $filterable = [
            'language' => $languages->count() > 1 || ($languages->count() === 1
                && $this->editionPrintings($edition)->whereDoesntHave('languages')->exists()),
        ];
        foreach (['rarity', 'finish'] as $dimension) {
            $count = $terms->where('dimension', $dimension)->count();
            $filterable[$dimension] = $count > 1 || ($count === 1 && $this->editionPrintings($edition)
                ->whereDoesntHave('traits', fn (Builder $traits) => $this->effectiveTraits($traits, $dimension))->exists());
        }


        return [
            'filterable' => $filterable,
            'languages' => array_values($languages->map(PublicCatalogPresentation::language(...))->all()),
            'rarities' => array_values($terms->where('dimension', 'rarity')->map($facet)->all()),
            'finishes' => array_values($terms->where('dimension', 'finish')->map($facet)->all()),
        ];
    }

    public function findPrinting(Game $game, string $key): CardPrinting
    {
        return CardVisibility::printings($game)->where('key', $key)->with([
            ...self::summaryRelations(),
            ...self::editionRelations(),
            'catalogEntries.distributions' => fn ($query) => $query->orderBy('id'),
            'catalogEntries.distributions.market',
            'catalogEntries.distributions.release.market',
            'references.placement.side',
            'references.placement.state',
            'sides.states.placements' => fn ($query) => $query->orderBy('sort_order')->orderBy('key'),
            'sides.states.placements.part.card.referenceLanguage',
            'sides.states.placements.part.abilities' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
        ])->firstOrFail();
    }

    /** @return Collection<int, CardPrinting> */
    public function variants(CardPrinting $printing): Collection
    {
        return CardVisibility::printings($printing->game)->where('variant_group_id', $printing->variant_group_id)
            ->whereKeyNot($printing->id)->with([...self::summaryRelations(), ...self::editionRelations()])
            ->orderBy('sort_order')->orderBy('key')->get();
    }

    /**
     * @param  list<int>  $cardIds
     * @return Collection<int, CardPrinting>
     */
    public function mechanicalFamily(CardPrinting $printing, array $cardIds): Collection
    {
        if ($cardIds === []) {
            return new Collection;
        }
        $related = CardRelation::query()->where('game_id', $printing->game_id)->where('type', 'mechanical_family')
            ->where(fn (Builder $query) => $query->whereIn('source_card_id', $cardIds)->orWhereIn('target_card_id', $cardIds))
            ->get(['source_card_id', 'target_card_id'])
            ->flatMap(fn (CardRelation $relation) => [$relation->source_card_id, $relation->target_card_id])
            ->diff($cardIds)->unique()->values();
        if ($related->isEmpty()) {
            return new Collection;
        }

        return CardVisibility::printings($printing->game)->whereKeyNot($printing->id)
            ->where('variant_group_id', '!=', $printing->variant_group_id)
            ->whereHas('placements', fn (Builder $placement) => $placement->where('role', 'rules')
                ->whereHas('part', fn (Builder $part) => $part->whereIn('card_id', $related)))
            ->with(self::summaryRelations())->orderBy('sort_order')->orderBy('key')->get();
    }

    /** @return list<array{relation: CardPrintingRelation, printing: CardPrinting}> */
    public function printingRelations(CardPrinting $printing): array
    {
        $relations = CardPrintingRelation::query()->where('game_id', $printing->game_id)
            ->where(fn (Builder $query) => $query
                ->where(fn (Builder $outgoing) => $outgoing->where('source_printing_id', $printing->id)
                    ->whereHas('targetPrinting', CardVisibility::constrainPrinting(...)))
                ->orWhere(fn (Builder $incoming) => $incoming->where('target_printing_id', $printing->id)
                    ->whereHas('sourcePrinting', CardVisibility::constrainPrinting(...))))
            ->orderBy('type')->orderBy('id')->get();
        if ($relations->isEmpty()) {
            return [];
        }
        $endpoint = fn (CardPrintingRelation $relation): int => $relation->source_printing_id === $printing->id
            ? $relation->target_printing_id : $relation->source_printing_id;
        $visible = CardVisibility::printings($printing->game)->whereKey($relations->map($endpoint)->unique()->all())
            ->with(self::summaryRelations())->get()->keyBy('id');

        return array_values($relations->flatMap(function (CardPrintingRelation $relation) use ($visible, $endpoint): array {
            $other = $visible->get($endpoint($relation));

            return $other === null ? [] : [['relation' => $relation, 'printing' => $other]];
        })->all());
    }

    /** @return Builder<CardAssembly> */
    public static function assembliesFor(CardPrinting $printing): Builder
    {
        return CardVisibility::assemblies($printing->game)
            ->whereHas('members', fn (Builder $query) => $query->where('printing_id', $printing->id));
    }

    /** @return Collection<int, CardAssembly> */
    public function assemblies(CardPrinting $printing): Collection
    {
        $public = self::assembliesFor($printing);
        $assemblies = (clone $public)->orderBy('key')->with([
            'members' => fn ($query) => $query->orderBy('sort_order')->orderBy('slot'),
            'members.placement',
            'members.printing' => function ($relation): void {
                /** @var Builder<CardPrinting> $query */
                $query = $relation->getQuery();
                CardVisibility::constrainPrinting($query)->with(self::summaryRelations());
            },
            'resultCard' => fn ($query) => $query->where('cards.is_visible', true),
            'resultCard.parts' => fn ($query) => $query->orderBy('sort_order')->orderBy('key'),
            'resultCard.parts.abilities' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            'resultCard.referenceLanguage',
            'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
        ])->get();
        if ($assemblies->isEmpty()) {
            return $assemblies;
        }

        // Check the assembled graph after the eager loads. Read the eligible roots and current
        // member identities in one statement so a changed membership cannot authorize an older one.
        $public->whereKey($assemblies->modelKeys())->select('card_assemblies.id', 'card_assemblies.result_card_id');
        $confirmed = $printing->getConnection()->query()->fromSub($public->toBase(), 'public_assemblies')
            ->join('card_assembly_members as member', 'member.assembly_id', '=', 'public_assemblies.id')
            ->orderBy('member.id')->get([
                'public_assemblies.id', 'public_assemblies.result_card_id', 'member.id as member_id', 'member.printing_id', 'member.placement_id',
            ])->groupBy('id');

        return $assemblies->filter(function (CardAssembly $assembly) use ($confirmed): bool {
            $current = $confirmed->get($assembly->id);
            if ($current === null || $current->first()->result_card_id !== $assembly->result_card_id
                || ($assembly->result_card_id !== null && $assembly->resultCard === null)) {
                return false;
            }
            $loadedMembers = $assembly->members->sortBy('id');
            if ($loadedMembers->contains(fn (CardAssemblyMember $member): bool => ! $member->getRelation('printing') instanceof CardPrinting
                || ($member->placement_id !== null && $member->placement === null))) {
                return false;
            }

            return $current->mapWithKeys(fn ($member) => [$member->member_id => [$member->printing_id, $member->placement_id]])->all()
                === $loadedMembers->mapWithKeys(fn (CardAssemblyMember $member) => [$member->id => [$member->printing_id, $member->placement_id]])->all();
        })->values();
    }

    /**
     * @return array<int|string, mixed>
     */
    public static function summaryRelations(): array
    {
        return [
            'game',
            'sides' => fn ($query) => $query->orderByDesc('side'),
            'sides.states' => fn ($query) => $query->orderBy('sort_order')->orderBy('key'),
            'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            'languages' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id'),
            'languages.language',
            'traits.term',
            'references' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id'),
        ];
    }

    /** @return array<int|string, mixed> */
    private static function editionRelations(): array
    {
        return [
            'catalogEntries' => fn ($query) => CardVisibility::constrainEntry($query->getQuery())->orderBy('sort_order')->orderBy('id'),
            'catalogEntries.edition.language',
            'catalogEntries.edition.expansion.catalog.defaultLanguage',
        ];
    }

    /** @return Builder<CardPrinting> */
    private function editionPrintings(ExpansionEdition $edition): Builder
    {
        return CardVisibility::constrainPrinting(CardPrinting::query(), $edition->id)->where('game_id', $edition->game_id);
    }

    /** @param Builder<CardPrinting> $query */
    private function catalogOrder(Builder $query, ExpansionEdition $edition): void
    {
        $entryOrder = CardCatalogEntry::query()->select('sort_order')->where('edition_id', $edition->id)
            ->whereColumn('printing_id', 'card_printings.id');
        // Numeric runs compare by significant length then digits, avoiding integer
        // overflow. Equal numbers (2 / 02) retain the printing-key tie breaker.
        $reference = CardReference::query()->selectRaw(<<<'SQL'
            (SELECT array_agg(
                CASE WHEN chunk[1] ~ '^[0-9]+$'
                    THEN '0' || lpad(length(ltrim(chunk[1], '0'))::text, 10, '0') || ltrim(chunk[1], '0')
                    ELSE '1' || lower(chunk[1]) END
                ORDER BY position)
             FROM regexp_matches(card_references.value, '([0-9]+|[^0-9]+)', 'g')
                WITH ORDINALITY AS parts(chunk, position))
            SQL)->whereColumn('printing_id', 'card_printings.id')
            ->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id')->limit(1);
        $query->orderBy($entryOrder)->orderBy('card_printings.sort_order')->orderBy($reference);
    }

    /**
     * @param  Builder<CardPrintingTrait>  $query
     * @return Builder<CardPrintingTrait>
     */
    private function effectiveTraits(Builder $query, string $dimension): Builder
    {
        $query->where('card_printing_traits.dimension', $dimension);
        if (CardTraitDimensions::all()[$dimension]['multiple']) {
            return $query;
        }

        // A common term in a single-value dimension applies on each side without a local override.
        $overrides = CardPrintingTrait::query()->from('card_printing_traits as local_traits')->selectRaw('1')
            ->whereColumn('local_traits.side_id', 'card_printing_sides.id')->where('local_traits.dimension', $dimension);
        $sides = CardPrintingSide::query()->selectRaw('1')
            ->whereColumn('card_printing_sides.printing_id', 'card_printing_traits.printing_id')->whereNotExists($overrides->toBase());

        return $query->where(fn (Builder $scope) => $scope->whereNotNull('card_printing_traits.side_id')->orWhereExists($sides->toBase()));
    }

    /** @param Builder<CardPrinting> $query */
    private function search(Builder $query, string $term): void
    {
        $pattern = CatalogRules::containsPattern($term);
        $byName = static fn (Builder $names) => $names->where('name', 'ilike', $pattern)
            ->orWhereRaw('exists (select 1 from jsonb_each_text(display_name) as translation where translation.value ilike ?)', [$pattern]);
        $query->where(fn (Builder $printings) => $byName($printings)
            ->orWhereHas('references', fn (Builder $references) => $references->where('value', 'ilike', $pattern)
                ->orWhere('namespace', 'ilike', $pattern)->orWhereRaw("value || '/' || denominator ilike ?", [$pattern]))
            ->orWhereHas('placements.part', fn (Builder $parts) => $byName($parts)->orWhereHas('card', $byName)));
    }
}

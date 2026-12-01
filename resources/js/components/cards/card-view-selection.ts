import type {
    CardDetail,
    CardPage,
    CardSelection,
    CardViewQuery,
} from '@/types/cards';

export function selectCardView(
    card: CardDetail,
    query: CardViewQuery,
): CardSelection {
    const surface =
        card.surfaces.find(({ key }) => key === query.side) ??
        card.surfaces.find(({ key }) => key === 'front') ??
        card.surfaces[0];
    const state =
        surface.states.find(({ key }) => key === query.state) ??
        surface.states.find(({ isDefault }) => isDefault) ??
        surface.states[0];
    const placement =
        state.placements.find(({ key }) => key === query.part) ??
        state.placements[0];

    return {
        sideKey: surface.key,
        stateKey: state.key,
        placementKey: placement?.key ?? null,
        assemblyKey:
            card.assemblies.find(({ key }) => key === query.assembly)?.key ??
            null,
    };
}

export function cardViewQuery(
    selection: CardSelection,
): Record<string, string> {
    return {
        side: selection.sideKey,
        state: selection.stateKey,
        ...(selection.placementKey !== null
            ? { part: selection.placementKey }
            : {}),
        ...(selection.assemblyKey !== null
            ? { assembly: selection.assemblyKey }
            : {}),
    };
}

export function cardFilterQuery(
    filters: CardPage['filters'],
    edition: string,
): Record<string, string> {
    return {
        edition,
        ...(filters.q ? { q: filters.q } : {}),
        ...(filters.cardLanguage ? { cardLanguage: filters.cardLanguage } : {}),
        ...(filters.rarity ? { rarity: filters.rarity } : {}),
        ...(filters.finish ? { finish: filters.finish } : {}),
        ...(filters.cardSort !== 'catalog'
            ? { cardSort: filters.cardSort }
            : {}),
        cardPage: '1',
    };
}

export function cardFiltersAfterResponse(
    filters: CardPage['filters'],
    submittedQuery: string | null,
    draftQuery: string,
): CardPage['filters'] {
    if (submittedQuery !== null && draftQuery !== submittedQuery) {
        return { ...filters, q: draftQuery };
    }

    return filters;
}

export function cardViewUrl(url: string, selection: CardSelection): string {
    const query = new URLSearchParams(cardViewQuery(selection));
    // Inertia keeps the fragment when the GET URL matches Laravel's normalized query.
    query.sort();

    return (
        url +
        '?' +
        query +
        (selection.assemblyKey === null
            ? ''
            : '#assembly-' + selection.assemblyKey)
    );
}

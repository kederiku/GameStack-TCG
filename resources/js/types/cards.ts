import type {
    CatalogLanguage,
    EditionRelease,
    PublicationStatus,
} from '@/types/catalog';

export type LocalizedText = {
    value: string | null;
    language: string | null;
    fallback: boolean;
};

export type CostComponent = {
    kind: 'resource' | 'action' | 'condition';
    symbol: string;
    quantity: string | null;
    condition: string | null;
};

export type PublicCardField = {
    key: string;
    label: string;
    value: string | null;
    language: string | null;
    cost: CostComponent[] | null;
};

export type PublicCardImage = {
    url: string;
    alt: string;
    credit: string | null;
    kind: 'scan' | 'provided' | 'detail' | 'assembled' | 'demonstration';
};

export type PublicCardTrait = {
    dimension: string;
    key: string;
    name: string;
};

export type CardSummary = {
    key: string;
    url: string;
    title: LocalizedText;
    mainReference: string | null;
    languages: (CatalogLanguage & { isPrimary: boolean })[];
    traits: PublicCardTrait[];
    image: PublicCardImage | null;
};

export type PrintedObservation<T> =
    | { status: 'known'; value: T }
    | { status: 'absent' | 'unknown' };

export type PrintedText = { language: string | null; text: string }[];

export type PrintedFieldValue =
    | boolean
    | number
    | string
    | PrintedText
    | CostComponent[]
    | { type: string; value: string }[]
    | { label: string; value: string; unit: string | null }[];

export type PrintedSnapshot = {
    version: 1;
    fields: Partial<Record<string, PrintedObservation<PrintedFieldValue>>>;
    blocks: PrintedObservation<
        {
            kind: string;
            title: PrintedObservation<PrintedText>;
            text: PrintedObservation<PrintedText>;
            cost: PrintedObservation<CostComponent[]>;
            value: PrintedObservation<string>;
        }[]
    >;
};

export type CardSelection = {
    sideKey: 'front' | 'back';
    stateKey: string;
    placementKey: string | null;
    assemblyKey: string | null;
};

export type CardViewQuery = {
    side?: string;
    state?: string;
    part?: string;
    assembly?: string;
};

export type CardReferenceView = {
    name: LocalizedText;
    subtitle: LocalizedText;
    description: LocalizedText;
    verifiedOn: string | null;
    externalReferences: {
        kind: string;
        identifier: string;
        url: string | null;
    }[];
    fields: PublicCardField[];
    flavorText: LocalizedText;
    abilities: {
        key: string;
        kind: string;
        title: LocalizedText;
        text: LocalizedText;
        cost: CostComponent[];
        value: string | null;
    }[];
};

export type CardSurface = {
    key: 'front' | 'back';
    label: string;
    illustrationCredit: string | null;
    traits: PublicCardTrait[];
    states: {
        key: string;
        label: LocalizedText;
        isDefault: boolean;
        images: PublicCardImage[];
        placements: {
            key: string;
            fragmentKey: string | null;
            role: 'rules' | 'visual-reference';
            reference: CardReferenceView;
            printedSnapshot: PrintedSnapshot | null;
        }[];
    }[];
};

export type CardAssemblyView = {
    key: string;
    title: LocalizedText;
    kind: 'functional' | 'panorama';
    result: CardReferenceView[];
    images: PublicCardImage[];
    members: {
        slot: string;
        orientation: number;
        printing: CardSummary;
        placement: { url: string; image: PublicCardImage | null } | null;
    }[];
};

export type CardEditionLink = {
    name: string;
    language: CatalogLanguage;
    expansionTitle: LocalizedText;
    url: string;
};

export type PublicCardSource = {
    url: string;
    organization: string;
    kind: 'publisher' | 'observation';
    accessedOn: string;
    scope: {
        field: string | null;
        language: string | null;
        market: string | null;
        period: string | null;
    } | null;
};

export type CardDistributionView = {
    market: { key: string; name: string } | null;
    channel: EditionRelease['channel'] | null;
    releasedOn: string | null;
    announcedPeriod: LocalizedText;
    status: PublicationStatus | null;
    product: string | null;
    notes: string | null;
    sourceUrl: string | null;
    sources: PublicCardSource[];
};

export type CardDetail = CardSummary & {
    profileKey: string;
    surfaces: CardSurface[];
    selected: CardSelection;
    variants: { printing: CardSummary; editions: CardEditionLink[] }[];
    mechanicalFamily: CardSummary[];
    catalogEntries: (CardEditionLink & {
        distributions: CardDistributionView[];
    })[];
    assemblies: CardAssemblyView[];
    sources: PublicCardSource[];
    printingDetails: {
        objectType: string;
        languageMode: 'known' | 'textless' | 'unknown';
        widthMm: string | null;
        heightMm: string | null;
        material: string | null;
        printQuantity: number | null;
        notes: string | null;
    };
    references: {
        type: string;
        namespace: string | null;
        value: string;
        denominator: string | null;
        isPrimary: boolean;
        placement:
            | (Omit<CardSelection, 'assemblyKey' | 'placementKey'> & {
                  placementKey: string;
              })
            | null;
    }[];
    printingRelations: {
        type: 'correction' | 'reprint' | 'reproduction' | 'editorial';
        printing: CardSummary;
        notes: string | null;
        sources: PublicCardSource[];
    }[];
};

export type CardPage = {
    data: CardSummary[];
    total: number;
    currentPage: number;
    lastPage: number;
    links: { url: string | null; label: string; active: boolean }[];
    filters: {
        q: string;
        cardLanguage: string | null;
        rarity: string | null;
        finish: string | null;
        cardSort: 'catalog' | 'name';
    };
    facets: {
        filterable?: { language: boolean; rarity: boolean; finish: boolean };
        languages: CatalogLanguage[];
        rarities: { key: string; name: string }[];
        finishes: { key: string; name: string }[];
    };
};

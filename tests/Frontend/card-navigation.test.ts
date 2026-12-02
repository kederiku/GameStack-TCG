import assert from 'node:assert/strict';
import { test } from 'node:test';
import type { CardDetail } from '../../resources/js/types/cards.ts';
import { switchLocale } from '../../resources/js/lib/localized-navigation.ts';
import {
    cardFilterQuery,
    cardViewQuery,
    cardViewUrl,
    selectCardView,
} from '../../resources/js/components/cards/card-view-selection.ts';

const label = { value: 'Original label', language: 'en', fallback: false };
const state = (key: string, isDefault = false) => ({
    key,
    label,
    isDefault,
    images: [],
    placements: [],
});
const card: CardDetail = {
    key: 'sample',
    url: '/fr/tcg/cartes/versions/sample',
    title: label,
    mainReference: null,
    languages: [],
    traits: [],
    image: null,
    profileKey: 'generic',
    selected: {
        sideKey: 'front',
        stateKey: 'standard',
        placementKey: null,
        assemblyKey: null,
    },
    surfaces: [
        {
            key: 'front',
            label: 'Recto',
            illustrationCredit: null,
            traits: [],
            states: [state('standard', true)],
        },
        {
            key: 'back',
            label: 'Verso',
            illustrationCredit: null,
            traits: [],
            states: [state('01'), state('standard', true), state('1')],
        },
    ],
    variants: [],
    mechanicalFamily: [],
    catalogEntries: [],
    assemblies: [],
    sources: [],
    printingDetails: {
        objectType: 'card',
        languageMode: 'unknown',
        widthMm: null,
        heightMm: null,
        material: null,
        printQuantity: null,
        notes: null,
    },
    references: [],
    printingRelations: [],
};

void test('a removed state falls back within the selected face and view keys stay opaque', () => {
    const selected = selectCardView(card, { side: 'back', state: 'missing' });
    assert.equal(selected.sideKey, 'back');
    assert.equal(selected.stateKey, 'standard');
    assert.equal(cardViewQuery(selected).side, 'back');
    assert.deepEqual(
        cardViewQuery(selectCardView(card, { side: 'back', state: '01' })),
        { side: 'back', state: '01' },
    );
    assert.deepEqual(
        cardViewQuery(
            selectCardView(card, {
                side: 'foreign',
                state: '01',
                part: 'foreign-part',
                assembly: 'foreign-assembly',
            }),
        ),
        { side: 'front', state: 'standard' },
    );
});

void test('changing a filter returns to card page 1 with the selected edition and other filters', () => {
    assert.deepEqual(
        cardFilterQuery(
            {
                q: '0001',
                cardLanguage: 'ja',
                rarity: null,
                finish: 'foil',
                cardSort: 'name',
            },
            'fr',
        ),
        {
            edition: 'fr',
            q: '0001',
            cardLanguage: 'ja',
            finish: 'foil',
            cardSort: 'name',
            cardPage: '1',
        },
    );
});

void test('an assembly link matches the server query order so Inertia keeps its fragment', () => {
    const url = cardViewUrl('/fr/tcg/cartes/versions/sample', {
        sideKey: 'back',
        stateKey: '01',
        placementKey: '01',
        assemblyKey: 'panorama',
    });

    assert.equal(
        url,
        '/fr/tcg/cartes/versions/sample?assembly=panorama&part=01&side=back&state=01#assembly-panorama',
    );
});

void test('the locale POST follows only the selected assembly anchor', () => {
    const route = 'games.cards.show';
    const target =
        '/en/tcg/cards/printings/sample?assembly=panorama&part=01&side=back&state=01';
    const endpoint = '/fr/preferences/langue';
    for (const [hash, preserveScroll] of [
        ['#assembly-panorama', false],
        ['#assembly-stale', true],
        ['', true],
    ] as const) {
        const posts: unknown[] = [];
        switchLocale(
            { alternates: { en: target }, locale: 'en', route, endpoint, hash },
            (...request) => posts.push(request),
        );
        assert.deepEqual(posts, [
            [
                endpoint,
                { locale: 'en', route, target: target + hash },
                {
                    preserveScroll,
                    preserveState: true,
                    headers: { 'X-Locale-Switch': 'true' },
                },
            ],
        ]);
    }
});

void test('changing a view keeps a valid section anchor and drops unavailable sections', () => {
    const selected = selectCardView(card, { side: 'back' });
    assert.ok(
        cardViewUrl(card.url, selected, '#card-art').endsWith('#card-art'),
    );
    assert.ok(
        cardViewUrl(
            card.url,
            { ...selected, placementKey: 'main' },
            '#card-rules',
        ).endsWith('#card-rules'),
    );
    assert.ok(!cardViewUrl(card.url, selected, '#card-rules').includes('#'));
    assert.ok(!cardViewUrl(card.url, selected, '#unknown').includes('#'));
});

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

void test('changing interface language keeps the exact selected printing and view anchor', () => {
    const view = cardViewQuery({
        sideKey: 'back',
        stateKey: '01',
        placementKey: '01',
        assemblyKey: 'panorama',
    });
    let visit: string | undefined;
    switchLocale(
        {
            en: '/en/tcg/cards/versions/sample?' + new URLSearchParams(view),
        },
        'en',
        '#assembly-panorama',
        (url) => (visit = url),
    );
    assert.equal(
        visit,
        '/en/tcg/cards/versions/sample?side=back&state=01&part=01&assembly=panorama#assembly-panorama',
    );
});

import assert from 'node:assert/strict';
import { test } from 'node:test';
import type { TestContext } from 'node:test';
import { createElement } from 'react';
import { renderToString } from 'react-dom/server';
import { createInertiaApp } from '@inertiajs/react';
import type {
    CardDetail,
    CardReferenceView,
    CardSummary,
    LocalizedText,
} from '../../resources/js/types/cards.ts';
import { createSsrTestServer } from './ssr-server.ts';

const text = (
    value: string | null,
    language = 'ja',
    fallback = true,
): LocalizedText => ({
    value,
    language: value === null ? null : language,
    fallback: value !== null && fallback,
});

function fixture(locale: string): CardDetail {
    const title = text('Title of physical printing', 'en', locale !== 'en');
    const cardUrl =
        locale === 'fr' ? '/fr/tcg/cartes/versions' : '/en/tcg/cards/printings';
    const printing: CardSummary = {
        key: 'sample',
        url: cardUrl + '/sample',
        title,
        mainReference: '001/010',
        languages: [{ code: 'ja', name: 'Japanese', isPrimary: true }],
        traits: [
            { dimension: 'rarity', key: 'front-rarity', name: 'Front Rarity' },
        ],
        image: null,
    };
    const effect = (
        key: string,
        kind: string,
        value: string,
        rules: string,
    ) => ({
        key,
        kind,
        title: text(null),
        text: text(rules, locale, false),
        value,
        cost: [
            {
                kind: 'resource' as const,
                symbol: 'X',
                quantity: '0',
                condition: null,
            },
        ],
    });
    const front: CardReferenceView = {
        name: text('表側の名前'),
        subtitle: text('副題'),
        description: text('説明'),
        verifiedOn: '2026-11-30',
        externalReferences: [
            { kind: 'official', identifier: '0001', url: null },
        ],
        fields: [
            {
                key: 'lore',
                label: 'Lore',
                value: '0',
                language: null,
                cost: null,
            },
            {
                key: 'power',
                label: 'Power',
                value: '*',
                language: null,
                cost: null,
            },
            {
                key: 'willpower',
                label: 'Willpower',
                value: null,
                language: null,
                cost: null,
            },
        ],
        flavorText: text('物語の余韻'),
        abilities: [
            effect('pendulum', 'pendulum', '120+', 'Reference pendulum rules'),
            effect('trigger', 'trigger', 'X', 'Reference trigger rules'),
        ],
    };
    const edition = {
        name: 'Official Edition',
        language: { code: 'ja', name: 'Japanese' },
        expansionTitle: text('Localized Expansion', locale, false),
        url: '/' + locale + '/tcg/intl/base?edition=ja',
    };
    return {
        ...printing,
        profileKey: 'lorcana',
        selected: {
            sideKey: 'front',
            stateKey: 'standard',
            placementKey: 'main',
            assemblyKey: 'panorama',
        },
        surfaces: [
            {
                key: 'front',
                label: 'Front',
                illustrationCredit: 'Front Artist',
                traits: printing.traits,
                states: [
                    {
                        key: 'standard',
                        label: text('Standard', locale, false),
                        isDefault: true,
                        images: [],
                        placements: [
                            {
                                key: 'main',
                                fragmentKey: 'left',
                                role: 'rules',
                                reference: front,
                                printedSnapshot: {
                                    version: 1,
                                    fields: {
                                        name: {
                                            status: 'known',
                                            value: [
                                                {
                                                    language: 'ja',
                                                    text: '<script>Printed text</script>',
                                                },
                                            ],
                                        },
                                        lore: { status: 'absent' },
                                    },
                                    blocks: { status: 'unknown' },
                                },
                            },
                            {
                                key: 'other',
                                fragmentKey: 'right',
                                role: 'rules',
                                reference: { ...front, name: text('第二区画') },
                                printedSnapshot: null,
                            },
                        ],
                    },
                    {
                        key: 'alternate',
                        label: text('別の状態'),
                        isDefault: false,
                        images: [],
                        placements: [],
                    },
                ],
            },
            {
                key: 'back',
                label: 'Back',
                illustrationCredit: 'Back Artist',
                traits: [
                    {
                        dimension: 'rarity',
                        key: 'back-rarity',
                        name: 'Back Rarity',
                    },
                ],
                states: [
                    {
                        key: 'standard',
                        label: text('Standard', locale, false),
                        isDefault: true,
                        images: [
                            {
                                url: '/back.avif',
                                alt: 'Actual back art',
                                credit: null,
                                kind: 'scan',
                            },
                        ],
                        placements: [
                            {
                                key: 'main',
                                fragmentKey: null,
                                role: 'rules',
                                reference: {
                                    ...front,
                                    name: text('裏側の名前'),
                                    fields: [
                                        {
                                            key: 'power',
                                            label: 'Power',
                                            value: '9001',
                                            language: null,
                                            cost: null,
                                        },
                                    ],
                                    abilities: [],
                                },
                                printedSnapshot: null,
                            },
                        ],
                    },
                ],
            },
        ],
        variants: [
            {
                printing: {
                    ...printing,
                    key: 'foil',
                    url: cardUrl + '/foil',
                    title: text(
                        'Alternate physical printing',
                        'en',
                        locale !== 'en',
                    ),
                    traits: [
                        {
                            dimension: 'finish',
                            key: 'foil',
                            name: 'Holographic',
                        },
                    ],
                },
                editions: [
                    {
                        ...edition,
                        expansionTitle: text('英語版エディション'),
                    },
                ],
            },
        ],
        mechanicalFamily: [],
        catalogEntries: [{ ...edition, distributions: [] }],
        assemblies: [
            {
                key: 'panorama',
                title: text('Two-card panorama', 'en', locale !== 'en'),
                kind: 'panorama',
                result: [],
                images: [],
                members: [
                    {
                        slot: 'left',
                        orientation: 0,
                        printing: {
                            ...printing,
                            image: {
                                url: '/default-member.avif',
                                alt: 'Default member art',
                                credit: null,
                                kind: 'provided',
                            },
                        },
                        placement: {
                            url: printing.url + '?part=01&side=back&state=01',
                            image: {
                                url: '/exact-member.avif',
                                alt: 'Exact member placement art',
                                credit: null,
                                kind: 'provided',
                            },
                        },
                    },
                ],
            },
        ],
        sources: [],
        printingDetails: {
            objectType: 'fragment',
            languageMode: 'known',
            widthMm: '63.50',
            heightMm: '88.00',
            material: 'Paper',
            printQuantity: 100,
            notes: 'Physical notes',
        },
        references: [
            {
                type: 'collector-number',
                namespace: 'Set',
                value: '001',
                denominator: '010',
                isPrimary: true,
                placement: {
                    sideKey: 'front',
                    stateKey: 'standard',
                    placementKey: 'main',
                },
            },
        ],
        printingRelations: [],
    };
}

async function renderCard(
    context: TestContext,
    locale: 'fr' | 'en',
    side: 'front' | 'back' = 'front',
    returnTo?: string,
    transform?: (card: CardDetail) => void,
) {
    const server = await createSsrTestServer(context);
    try {
        const { LocaleProvider } = await server.ssrLoadModule(
            '/resources/js/i18n/provider.tsx',
        );
        const { default: Page } = await server.ssrLoadModule(
            '/resources/js/pages/games/card.tsx',
        );
        const card = fixture(locale);
        card.selected.sideKey = side;
        transform?.(card);
        const response = await createInertiaApp({
            page: {
                component: 'games/card',
                props: {
                    locale,
                    currentGame: {
                        id: 1,
                        slug: 'tcg',
                        name: 'TCG',
                        nameLanguage: null,
                        url: '/' + locale + '/tcg',
                        imageUrl: null,
                    },
                    card,
                    errors: {},
                },
                url:
                    card.url +
                    '?side=' +
                    side +
                    '&assembly=panorama' +
                    (returnTo
                        ? '&returnTo=' + encodeURIComponent(returnTo)
                        : ''),
                version: null,
                clearHistory: false,
                encryptHistory: false,
            },
            render: renderToString,
            resolve: () => Page,
            layout: () => [LocaleProvider],
            setup: ({ App, props }) => createElement(App, props),
        });
        assert.ok(response && typeof response === 'object');
        const articleStart = response.body.indexOf('<article');
        assert.ok(articleStart >= 0);
        return returnTo ? response.body : response.body.slice(articleStart);
    } finally {
        await server.close();
    }
}

void test('French reference rules preserve provenance, zero lore, unknowns, and symbolic values', async (context) => {
    const htmlWithZeroLore = await renderCard(context, 'fr');
    assert.match(htmlWithZeroLore, /lang="ja"[^>]*>表側の名前/);
    assert.match(htmlWithZeroLore, /Texte affiché en japonais/i);
    assert.match(htmlWithZeroLore, /Points de lore/);
    assert.match(htmlWithZeroLore, /Points de lore<\/dt><dd[^>]*>0<\/dd>/);
    assert.match(htmlWithZeroLore, /Texte d’ambiance/);
    assert.match(htmlWithZeroLore, /lang="ja"[^>]*>物語の余韻/);
    assert.match(htmlWithZeroLore, />Inconnu</);
    assert.match(htmlWithZeroLore, />\*<\/dd>/);
    assert.match(htmlWithZeroLore, /120\+/);
    assert.match(htmlWithZeroLore, />X</);
    assert.match(htmlWithZeroLore, /Effet Pendule/);
    assert.match(htmlWithZeroLore, /Déclenchement/);
});

void test('the selected printed name and subtitle lead while reference provenance remains available', async (context) => {
    const html = await renderCard(context, 'fr', 'front', undefined, (card) => {
        const snapshot =
            card.surfaces[0].states[0].placements[0].printedSnapshot!;
        snapshot.fields.name = {
            status: 'known',
            value: [{ language: 'fr', text: 'Mickey Mouse' }],
        };
        snapshot.fields.subtitle = {
            status: 'known',
            value: [{ language: 'fr', text: 'Sorcier renégat' }],
        };
    });
    assert.match(html, /<h1[^>]*lang="fr"[^>]*>Mickey Mouse<\/h1>/);
    assert.match(html, /lang="fr"[^>]*>Sorcier renégat/);
    assert.match(html, /lang="ja"[^>]*>表側の名前/);
    assert.ok(
        html.indexOf('Transcription imprimée') <
            html.indexOf('Reference pendulum rules'),
    );
    for (const id of [
        'card-art',
        'card-rules',
        'card-variants',
        'card-printing-details',
    ]) {
        assert.ok(html.includes('href="#' + id + '"'));
        assert.ok(html.includes('id="' + id + '"'));
    }
});

void test('an explicitly absent printed subtitle is not promoted from reference data', async (context) => {
    for (const status of ['absent', 'unknown'] as const) {
        const html = await renderCard(
            context,
            'fr',
            'front',
            undefined,
            (card) => {
                card.surfaces[0].states[0].placements[0].printedSnapshot!.fields.subtitle =
                    { status };
            },
        );
        const header = html.match(/<header[\s\S]*?<\/header>/)?.[0];
        assert.ok(header);
        if (status === 'absent') assert.doesNotMatch(header, /副題/);
        else assert.match(header, /副題/);
        assert.match(html, /副題/);
    }
});

void test('the original transcription is escaped and unknown printed rules stay unknown', async (context) => {
    const htmlWithMissingImage = await renderCard(context, 'en');
    assert.match(htmlWithMissingImage, /No image available/);
    assert.doesNotMatch(htmlWithMissingImage, /src=""/);
    assert.match(htmlWithMissingImage, /Printed transcription/);
    assert.match(
        htmlWithMissingImage,
        /lang="ja"[^>]*>&lt;script&gt;Printed text&lt;\/script&gt;/,
    );
    assert.doesNotMatch(htmlWithMissingImage, /<script>Printed text/);
    assert.match(htmlWithMissingImage, /Not recorded/);
    assert.match(htmlWithMissingImage, /Not printed/);
    assert.equal(
        htmlWithMissingImage.match(/Reference pendulum rules/g)?.length,
        1,
    );
});

void test('the selected back supplies its own image, name, traits, stats and credit', async (context) => {
    const html = await renderCard(context, 'en', 'back');
    assert.match(html, /src="\/back.avif"/);
    assert.match(html, /alt="Actual back art"/);
    assert.match(html, /<h1[^>]*lang="ja"[^>]*>裏側の名前<\/h1>/);
    assert.match(html, /9001/);
    assert.match(html, /Back Rarity/);
    assert.match(html, /Back Artist/);
    assert.doesNotMatch(html, /Front Rarity|Front Artist/);
});

void test('variants link to their own printing and identify edition, language and finish', async (context) => {
    const html = await renderCard(context, 'en');
    const variantHref = html.match(/href="([^" ]*\/foil[^" ]*)"/)?.[1];
    assert.ok(variantHref);
    const variantUrl = new URL(
        variantHref.replaceAll('&amp;', '&'),
        'https://example.test',
    );
    assert.equal(variantUrl.pathname, '/en/tcg/cards/printings/foil');
    assert.equal(
        variantUrl.searchParams.get('returnTo'),
        '/en/tcg/intl/base?edition=ja',
    );
    assert.match(html, /Official Edition/);
    assert.match(html, /Japanese/);
    assert.match(html, /Holographic/);
    assert.match(
        html,
        /href="[^"]*\?assembly=panorama[^"]*#assembly-panorama"/,
    );
    assert.match(html, /id="assembly-panorama"/);
    assert.match(html, /63\.50/);
    assert.match(html, /88\.00/);
});

void test('variant extension, state, and part captions visibly identify their fallback language', async (context) => {
    const html = await renderCard(context, 'en');
    for (const [label, element] of [
        ['英語版エディション', 'h3'],
        ['別の状態', 'button'],
        ['第二区画', 'button'],
    ]) {
        const caption = html
            .split('</' + element + '>')
            .find((part) => part.includes('>' + label + '</span>'))
            ?.split('<' + element)
            .at(-1);
        assert.ok(caption, label);
        assert.match(caption, /lang="ja"/);
        assert.match(caption, /Text shown in Japanese/);
    }
});

void test('assembled rules do not duplicate the main card section anchor', async (context) => {
    const html = await renderCard(context, 'en', 'front', undefined, (card) => {
        card.assemblies[0].result = [
            card.surfaces[0].states[0].placements[0].reference,
        ];
    });
    assert.equal((html.match(/id="card-rules"/g) ?? []).length, 1);
});

void test('the assembly links to the member placement and depicts its exact view', async (context) => {
    const html = await renderCard(context, 'en');
    const panel = html.slice(html.indexOf('id="assembly-panorama"'));
    const memberHref = panel.match(/href="([^" ]*\/sample\?[^" ]*)"/)?.[1];
    assert.ok(memberHref);
    const memberUrl = new URL(
        memberHref.replaceAll('&amp;', '&'),
        'https://example.test',
    );
    assert.equal(memberUrl.pathname, '/en/tcg/cards/printings/sample');
    assert.equal(memberUrl.searchParams.get('part'), '01');
    assert.equal(memberUrl.searchParams.get('side'), 'back');
    assert.equal(memberUrl.searchParams.get('state'), '01');
    assert.equal(
        memberUrl.searchParams.get('returnTo'),
        '/en/tcg/intl/base?edition=ja',
    );
    assert.match(panel, /src="\/exact-member.avif"/);
    assert.doesNotMatch(panel, /default-member.avif/);
});

void test('a related printing in another expansion keeps the original filtered list as its return', async (context) => {
    const origin =
        '/en/tcg/intl/other-expansion?edition=ja&q=origin&cardPage=2';
    const html = await renderCard(context, 'en', 'front', origin);
    const links = Array.from(
        html.matchAll(/href="([^"]*)"/g),
        (match) =>
            new URL(match[1].replaceAll('&amp;', '&'), 'https://example.test'),
    );
    assert.ok(
        links.some(
            (link) =>
                link.pathname === '/en/tcg/intl/other-expansion' &&
                link.searchParams.get('q') === 'origin' &&
                link.searchParams.get('cardPage') === '2',
        ),
    );
    const breadcrumb = html.slice(0, html.indexOf('</nav>'));
    assert.match(
        breadcrumb,
        /href="\/en\/tcg\/intl\/base\?edition=ja&amp;returnTo=%2Fen%2Ftcg"/,
    );
    assert.doesNotMatch(breadcrumb, /href="[^"]*other-expansion/);
    const nextVariant = links.find(
        (link) => link.pathname === '/en/tcg/cards/printings/foil',
    );
    assert.equal(nextVariant?.searchParams.get('returnTo'), origin);
});

import assert from 'node:assert/strict';
import { test } from 'node:test';
import { createElement } from 'react';
import { renderToString } from 'react-dom/server';
import { createInertiaApp } from '@inertiajs/react';
import { createSsrTestServer } from './ssr-server.ts';
import type { CardPage } from '../../resources/js/types/cards.ts';

void test('empty editions omit controls but filtered empty results retain a way to recover', async (context) => {
    const server = await createSsrTestServer(context);
    try {
        const { LocaleProvider } = await server.ssrLoadModule(
            '/resources/js/i18n/provider.tsx',
        );
        const { CardFilters } = await server.ssrLoadModule(
            '/resources/js/components/cards/card-filters.tsx',
        );
        for (const [total, query, selectedLanguage, languageFilterable] of [
            [0, '', null, false],
            [12, '', null, false],
            [12, '', null, true],
            [0, 'missing', 'fr', false],
        ] as const) {
            const cards: CardPage = {
                data: [],
                total,
                currentPage: 1,
                lastPage: 1,
                links: [],
                filters: {
                    q: query,
                    cardLanguage: selectedLanguage,
                    rarity: null,
                    finish: null,
                    cardSort: 'catalog',
                },
                facets: {
                    languages: [{ code: 'fr', name: 'Français' }],
                    rarities: [],
                    finishes: [],
                    filterable: {
                        language: languageFilterable,
                        rarity: false,
                        finish: false,
                    },
                },
            };
            const Page = () =>
                createElement(CardFilters, {
                    cards,
                    edition: 'fr',
                    url: '/fr/tcg/base',
                });
            const response = await createInertiaApp({
                page: {
                    component: 'filters',
                    props: { locale: 'fr', errors: {} },
                    url: '/fr/tcg/base',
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
            if (total === 0 && !query) {
                assert.doesNotMatch(
                    response.body,
                    /role="search"|role="combobox"/,
                );
            } else {
                assert.match(response.body, /role="search"/);
                assert.equal(
                    (response.body.match(/role="combobox"/g) ?? []).length,
                    query || languageFilterable ? 2 : 1,
                );
                if (query) {
                    assert.match(response.body, /value="missing"/);
                    assert.match(response.body, /Réinitialiser les filtres/);
                }
            }
        }
    } finally {
        await server.close();
    }
});

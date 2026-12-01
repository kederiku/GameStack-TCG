import assert from 'node:assert/strict';
import { setTimeout as wait } from 'node:timers/promises';
import { test } from 'node:test';
import { createFilterNavigation } from '../../resources/js/lib/filter-navigation.ts';

void test('language navigation uses server alternates, keeps filters and fragment, and cancels pending search first', async () => {
    const navigationModule =
        await import('../../resources/js/lib/localized-navigation.ts').catch(
            () => null,
        );
    assert.ok(navigationModule, 'localized navigation must exist');
    const visits: string[] = [];
    const navigation = createFilterNavigation(
        { q: '' },
        () => {
            visits.push('stale-search');
            return () => {};
        },
        15,
    );
    const unregister = navigationModule.registerPendingNavigation(
        navigation.cancel,
    );
    navigation.change({ q: 'pending' }, true);
    const endpoint = '/fr/preferences/langue';
    const route = 'games.show';
    const target =
        '/en/pokemon?q=base&catalog=international&language=fr&edition=ja&page=2';
    const posts: unknown[] = [];
    navigationModule.switchLocale(
        {
            alternates: { en: target },
            locale: 'en',
            route,
            endpoint,
            hash: '#releases',
        },
        (...request) => posts.push(request),
    );
    await wait(35);
    assert.deepEqual(visits, []);
    assert.deepEqual(posts, [
        [
            endpoint,
            { locale: 'en', route, target: target + '#releases' },
            {
                preserveScroll: true,
                preserveState: true,
                headers: { 'X-Locale-Switch': 'true' },
            },
        ],
    ]);
    unregister();
});

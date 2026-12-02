import assert from 'node:assert/strict';
import test from 'node:test';
import {
    getReturnTo,
    withReturnTo,
} from '../../resources/js/lib/catalog-return.ts';

await test('catalog return keeps both levels of filters, edition and pagination', () => {
    const listing = '/fr/pokemon?catalog=international&q=151&sort=name&page=2';
    const expansion = withReturnTo(
        '/fr/pokemon/international/151?edition=ja&cardPage=3',
        listing,
    );
    const card = withReturnTo(
        '/fr/pokemon/cartes/versions/example?side=back#details',
        expansion,
    );
    assert.equal(
        getReturnTo(card, ['/fr/pokemon/international/151'], '/fallback'),
        expansion,
    );
    assert.equal(getReturnTo(expansion, ['/fr/pokemon'], '/fallback'), listing);
    assert.ok(card.endsWith('#details'));
});

await test('direct links and invalid or unrelated returns fall back to their catalogue', () => {
    for (const value of [
        'https://example.com/fr/pokemon',
        '//example.com',
        '/\\example.com',
        '/fr/other',
        '/fr/pokemon/../other',
    ]) {
        const url = '/fr/pokemon/card?returnTo=' + encodeURIComponent(value);
        assert.equal(
            getReturnTo(url, ['/fr/pokemon'], '/fallback'),
            '/fallback',
        );
    }
    assert.equal(
        getReturnTo('/fr/pokemon/card', ['/fr/pokemon'], '/fallback'),
        '/fallback',
    );
});

await test('related-card returns accept another expansion of the same game only', () => {
    const origin = '/en/tcg/intl/other?edition=ja&q=card&cardPage=2';
    const card = withReturnTo('/en/tcg/cards/printings/sample', origin);
    assert.equal(
        getReturnTo(card, ['/en/tcg/intl/current'], '/fallback', '/en/tcg'),
        origin,
    );
    for (const invalid of [
        '/en/other/intl/expansion',
        '/en/tcg/cards/printings/sample',
        '//example.com/en/tcg/intl/other',
    ]) {
        assert.equal(
            getReturnTo(
                '/en/tcg/card?returnTo=' + encodeURIComponent(invalid),
                [],
                '/fallback',
                '/en/tcg',
            ),
            '/fallback',
        );
    }
});

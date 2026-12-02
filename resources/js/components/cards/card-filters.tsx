import { cn } from '@/lib/utils';
import { createFilterNavigation } from '@/lib/filter-navigation';
import { registerPendingNavigation } from '@/lib/localized-navigation';
import { router } from '@inertiajs/react';
import { ChevronDown, Search, X } from 'lucide-react';
import { useEffect, useId, useMemo, useState } from 'react';
import { cardFilterQuery } from '@/components/cards/card-view-selection';
import { FilterSelect } from '@/components/filter-select';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useLocale } from '@/hooks/use-locale';
import type { CardPage } from '@/types/cards';

function facetOptions(
    options: { value: string; label: string }[],
    selected: string | null,
    all: string,
    selectedLabel = selected,
) {
    return [
        { value: '*', label: all },
        ...options,
        ...(selected &&
        selectedLabel &&
        !options.some(({ value }) => value === selected)
            ? [{ value: selected, label: selectedLabel }]
            : []),
    ];
}

export function CardFilters({
    cards,
    edition,
    url,
}: {
    cards: CardPage;
    edition: string;
    url: string;
}) {
    const { t, languageName } = useLocale();
    const { filters, facets } = cards;
    const [draft, setDraft] = useState(filters);
    const [filtersOpen, setFiltersOpen] = useState(
        Boolean(
            filters.cardLanguage ||
            filters.rarity ||
            filters.finish ||
            filters.cardSort !== 'catalog',
        ),
    );
    const facetsId = useId();
    const navigation = useMemo(
        () =>
            createFilterNavigation(filters, (next, replace) => {
                let cancel = () => {};
                router.get(url, cardFilterQuery(next, edition), {
                    preserveScroll: true,
                    preserveState: true,
                    replace,
                    onCancelToken: (token) => {
                        cancel = () => token.cancel();
                    },
                });
                return () => cancel();
            }),
        [filters, edition, url],
    );
    useEffect(() => {
        setDraft(filters);
        const unregister = registerPendingNavigation(navigation.cancel);
        const unsubscribe = router.on('before', navigation.cancel);
        window.addEventListener('popstate', navigation.cancel);
        return () => {
            unregister();
            unsubscribe();
            navigation.cancel();
            window.removeEventListener('popstate', navigation.cancel);
        };
    }, [filters, navigation]);
    function update(values: Partial<CardPage['filters']>, debounce = false) {
        setDraft((current) => ({ ...current, ...values }));
        navigation.change(values, debounce);
    }
    const filtered = Boolean(
        draft.q ||
        draft.cardLanguage ||
        draft.rarity ||
        draft.finish ||
        draft.cardSort !== 'catalog',
    );

    // Keep the focused search mounted while a cleared draft is debouncing.
    const serverFiltered = Boolean(
        filters.q ||
        filters.cardLanguage ||
        filters.rarity ||
        filters.finish ||
        filters.cardSort !== 'catalog',
    );
    if (cards.total === 0 && !serverFiltered) return null;
    const showLanguage =
        (facets.filterable?.language ?? facets.languages.length > 0) ||
        Boolean(draft.cardLanguage);
    const showRarity =
        (facets.filterable?.rarity ?? facets.rarities.length > 0) ||
        Boolean(draft.rarity);
    const showFinish =
        (facets.filterable?.finish ?? facets.finishes.length > 0) ||
        Boolean(draft.finish);
    const facetCount = [showLanguage, showRarity, showFinish].filter(
        Boolean,
    ).length;

    return (
        <form
            role="search"
            aria-label={t('catalog.public-cards.search')}
            className="grid grid-cols-2 items-end gap-3 lg:grid-cols-[minmax(0,1.5fr)_repeat(var(--facet-columns),minmax(0,1fr))]"
            style={{ '--facet-columns': facetCount + 1 } as React.CSSProperties}
            onSubmit={(event) => {
                event.preventDefault();
                update({});
            }}
        >
            <div className="col-span-2 flex min-w-0 flex-col gap-2 lg:col-span-1">
                <Label
                    htmlFor="card-search"
                    className="text-xs font-normal text-muted-foreground"
                >
                    {t('catalog.public-cards.search')}
                </Label>
                <div className="relative">
                    <Search
                        className="pointer-events-none absolute top-3.5 left-3.5 size-4 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <Input
                        id="card-search"
                        type="search"
                        maxLength={150}
                        value={draft.q}
                        className="h-11 min-w-0 bg-card px-10 text-base md:text-sm"
                        placeholder={t(
                            'catalog.public-cards.search-placeholder',
                        )}
                        onChange={(event) => {
                            update({ q: event.target.value }, true);
                        }}
                    />
                    {draft.q && (
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            className="absolute top-0.5 right-1 size-10"
                            aria-label={t(
                                'catalog.catalog-filters.clear-search',
                            )}
                            onClick={() => update({ q: '' })}
                        >
                            <X className="size-4" aria-hidden="true" />
                        </Button>
                    )}
                </div>
            </div>
            <Button
                type="button"
                variant="outline"
                className="col-span-full min-h-11 justify-between lg:hidden"
                aria-expanded={filtersOpen}
                aria-controls={facetsId}
                onClick={() => setFiltersOpen(!filtersOpen)}
            >
                {t('catalog.public-cards.filters-and-sort')}
                <ChevronDown
                    className={cn('size-4', filtersOpen && 'rotate-180')}
                    aria-hidden="true"
                />
            </Button>
            <div
                id={facetsId}
                className={cn(
                    'col-span-full grid-cols-2 items-end gap-3 lg:contents',
                    filtersOpen ? 'grid' : 'hidden',
                )}
            >
                {showLanguage && (
                    <FilterSelect
                        label={t('catalog.public-cards.printed-language')}
                        value={draft.cardLanguage ?? '*'}
                        onValueChange={(cardLanguage) =>
                            update({
                                cardLanguage:
                                    cardLanguage === '*' ? null : cardLanguage,
                            })
                        }
                        options={facetOptions(
                            facets.languages.map(({ code, name }) => ({
                                value: code,
                                label: languageName(code, name),
                            })),
                            draft.cardLanguage,
                            t('catalog.catalog-filters.all-languages'),
                            draft.cardLanguage &&
                                languageName(draft.cardLanguage),
                        )}
                    />
                )}
                {showRarity && (
                    <FilterSelect
                        label={t('catalog.public-cards.traits.rarity')}
                        value={draft.rarity ?? '*'}
                        onValueChange={(rarity) =>
                            update({ rarity: rarity === '*' ? null : rarity })
                        }
                        options={facetOptions(
                            facets.rarities.map(({ key, name }) => ({
                                value: key,
                                label: name,
                            })),
                            draft.rarity,
                            t('catalog.public-cards.all-rarities'),
                        )}
                    />
                )}
                {showFinish && (
                    <FilterSelect
                        label={t('catalog.public-cards.traits.finish')}
                        value={draft.finish ?? '*'}
                        onValueChange={(finish) =>
                            update({ finish: finish === '*' ? null : finish })
                        }
                        options={facetOptions(
                            facets.finishes.map(({ key, name }) => ({
                                value: key,
                                label: name,
                            })),
                            draft.finish,
                            t('catalog.public-cards.all-finishes'),
                        )}
                    />
                )}
                <FilterSelect
                    label={t('catalog.catalog-filters.sort')}
                    value={draft.cardSort}
                    onValueChange={(cardSort) =>
                        update({
                            cardSort: cardSort === 'name' ? 'name' : 'catalog',
                        })
                    }
                    options={[
                        {
                            value: 'catalog',
                            label: t('catalog.public-cards.catalog-order'),
                        },
                        {
                            value: 'name',
                            label: t('catalog.catalog-filters.name-az'),
                        },
                    ]}
                />
            </div>
            {filtered && (
                <Button
                    type="button"
                    variant="ghost"
                    className="col-span-full justify-self-start"
                    onClick={() =>
                        update({
                            q: '',
                            cardLanguage: null,
                            rarity: null,
                            finish: null,
                            cardSort: 'catalog',
                        })
                    }
                >
                    <X className="size-4" aria-hidden="true" />
                    {t('catalog.show.reset-filters')}
                </Button>
            )}
        </form>
    );
}

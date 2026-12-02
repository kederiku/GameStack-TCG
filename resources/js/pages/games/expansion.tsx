import { getReturnTo, withReturnTo } from '@/lib/catalog-return';
import { useLocalizedRoutes } from '@/hooks/use-localized-routes';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { ArrowLeft, ChevronDown } from 'lucide-react';
import { FilterSelect } from '@/components/filter-select';
import { Breadcrumbs } from '@/components/breadcrumbs';
import { CardFilters } from '@/components/cards/card-filters';
import { CardGrid } from '@/components/cards/card-grid';
import { EditionImage } from '@/components/catalog/edition-image';
import { EditionReleases } from '@/components/catalog/edition-releases';
import { ExpansionCard } from '@/components/catalog/expansion-card';
import { useCatalogLabels } from '@/components/catalog/use-catalog-labels';
import { SegmentedPicker } from '@/components/segmented-picker';
import { Button } from '@/components/ui/button';
import { useLocale } from '@/hooks/use-locale';
import type { ExpansionDetail } from '@/types/catalog';
import type { PublicGame } from '@/types/game';

export default function ExpansionShow({
    currentGame,
    expansion,
}: {
    currentGame: PublicGame;
    expansion: ExpansionDetail;
}) {
    const routes = useLocalizedRoutes();
    const { t, tChoice, languageName } = useLocale();
    const { types, statuses } = useCatalogLabels();
    const edition = expansion.selectedEdition;
    const { cards } = expansion;
    const { url } = usePage();
    const fallbackUrl = `${currentGame.url}?catalog=${encodeURIComponent(expansion.catalog.key)}`;
    const catalogUrl = getReturnTo(url, [currentGame.url], fallbackUrl);
    const contextualUrl = withReturnTo(expansion.url, catalogUrl);
    const resetUrl = withReturnTo(
        `${expansion.url}?edition=${encodeURIComponent(edition?.language.code ?? '')}`,
        catalogUrl,
    );
    return (
        <>
            <Head title={`${expansion.name} — ${currentGame.name}`}>
                <meta
                    name="description"
                    content={
                        expansion.description ??
                        t('catalog.expansion-description', {
                            name: expansion.name,
                        })
                    }
                />
            </Head>
            <Breadcrumbs
                breadcrumbs={[
                    {
                        title: t('catalog.expansion.games'),
                        href: routes.home.url(),
                    },
                    {
                        title: currentGame.name,
                        lang: currentGame.nameLanguage ?? '',
                        href: currentGame.url,
                    },
                    {
                        title: expansion.catalog.name,
                        lang: expansion.catalog.nameLanguage ?? '',
                        href: catalogUrl,
                    },
                    {
                        title: expansion.name,
                        lang: expansion.nameLanguage ?? '',
                        href: '',
                    },
                ]}
            />
            <Button asChild variant="ghost" className="mt-5 -ml-3">
                <Link href={catalogUrl}>
                    <ArrowLeft className="size-4" />
                    {t('catalog.expansion.all-expansions')}
                </Link>
            </Button>
            <article className="pt-5 pb-10">
                {expansion.editionFallback && !edition && (
                    <p
                        role="status"
                        className="mb-5 rounded-lg border border-border bg-card p-4 text-sm text-muted-foreground"
                    >
                        {t('catalog.expansion.no-edition')}
                    </p>
                )}
                <div className="flex items-start gap-4 lg:gap-6">
                    <div className="hidden shrink-0 overflow-hidden rounded-xl border border-border bg-card has-[.edition-image-fallback]:hidden sm:block">
                        <EditionImage
                            imageUrl={edition?.imageUrl ?? null}
                            className="h-24 w-24 bg-transparent p-4 lg:h-32 lg:w-32"
                            fallbackClassName="edition-image-fallback"
                        />
                    </div>
                    <div className="min-w-0 flex-1">
                        <p className="text-xs text-muted-foreground">
                            {types[expansion.type]} ·{' '}
                            <span lang={expansion.catalog.nameLanguage ?? ''}>
                                {expansion.catalog.name}
                            </span>
                        </p>
                        <h1
                            lang={expansion.nameLanguage ?? ''}
                            className="mt-3 font-display text-4xl leading-tight font-black [overflow-wrap:anywhere] uppercase sm:text-5xl"
                        >
                            {expansion.name}
                        </h1>
                        {expansion.nameFallback && expansion.nameLanguage && (
                            <p className="mt-2 text-xs text-muted-foreground">
                                {t('catalog.expansion.name-shown-in')}{' '}
                                {languageName(expansion.nameLanguage)}
                            </p>
                        )}
                        {expansion.description !== null && (
                            <p
                                lang={expansion.descriptionLanguage ?? ''}
                                className="mt-4 text-sm leading-7 whitespace-pre-line text-muted-foreground"
                            >
                                {expansion.description}
                            </p>
                        )}
                        {edition && (
                            <div className="mt-6">
                                <p className="mb-3 hidden text-xs text-muted-foreground lg:block">
                                    {t('catalog.expansion.edition-language')}
                                </p>
                                <div className="max-w-sm lg:hidden">
                                    <FilterSelect
                                        label={t(
                                            'catalog.expansion.edition-language',
                                        )}
                                        value={edition.language.code}
                                        onValueChange={(language) =>
                                            router.get(
                                                contextualUrl,
                                                { edition: language },
                                                {
                                                    preserveScroll: true,
                                                    preserveState: true,
                                                },
                                            )
                                        }
                                        options={expansion.editions.map(
                                            (item) => ({
                                                value: item.language.code,
                                                label: languageName(
                                                    item.language.code,
                                                    item.language.name,
                                                ),
                                            }),
                                        )}
                                    />
                                </div>
                                <div className="hidden lg:block [&>[data-slot=toggle-group]]:mx-0 [&>[data-slot=toggle-group]]:justify-start">
                                    <SegmentedPicker
                                        label={t(
                                            'catalog.expansion.edition-language',
                                        )}
                                        value={edition.language.code}
                                        onValueChange={(language) =>
                                            router.get(
                                                contextualUrl,
                                                {
                                                    edition: language,
                                                },
                                                {
                                                    preserveScroll: true,
                                                    preserveState: true,
                                                },
                                            )
                                        }
                                        options={expansion.editions.map(
                                            (item) => ({
                                                value: item.language.code,
                                                label: languageName(
                                                    item.language.code,
                                                    item.language.name,
                                                ),
                                            }),
                                        )}
                                    />
                                </div>
                                {expansion.editionFallback && (
                                    <p
                                        role="status"
                                        className="mt-3 text-xs text-brand-highlight"
                                    >
                                        {t(
                                            'catalog.expansion.edition-fallback',
                                        )}
                                    </p>
                                )}
                                {edition.name !== expansion.name && (
                                    <dl className="mt-3">
                                        <dt className="text-xs text-muted-foreground">
                                            {t(
                                                'catalog.expansion.official-name',
                                            )}
                                        </dt>
                                        <dd
                                            lang={edition.language.code}
                                            className="mt-1 font-medium [overflow-wrap:anywhere]"
                                        >
                                            {edition.name}
                                        </dd>
                                    </dl>
                                )}
                            </div>
                        )}
                    </div>
                </div>
                <details className="group mt-5 rounded-xl border border-border">
                    <summary className="flex min-h-11 cursor-pointer list-none items-center gap-3 rounded-xl px-4 py-3 text-sm text-muted-foreground hover:text-foreground focus-visible:outline-2 focus-visible:outline-ring [&::-webkit-details-marker]:hidden">
                        {t('catalog.expansion.details-and-releases')}
                        <ChevronDown
                            className="ml-auto size-4 shrink-0 group-open:rotate-180"
                            aria-hidden="true"
                        />
                    </summary>
                    <div className="border-t border-border p-4">
                        <dl className="grid gap-5 sm:grid-cols-3">
                            <div className="min-w-0 sm:px-5">
                                <dt className="text-xs text-muted-foreground">
                                    {t('catalog.expansion.series')}
                                </dt>
                                <dd className="mt-2 text-sm font-medium [overflow-wrap:anywhere]">
                                    {expansion.series ? (
                                        <Link
                                            href={expansion.series.url}
                                            lang={
                                                expansion.series.nameLanguage ??
                                                ''
                                            }
                                            className="text-brand-highlight hover:underline"
                                        >
                                            {expansion.series.name}
                                        </Link>
                                    ) : (
                                        t(
                                            'catalog.expansion.standalone-expansion',
                                        )
                                    )}
                                </dd>
                            </div>
                            <div className="min-w-0 sm:px-5">
                                <dt className="text-xs text-muted-foreground">
                                    {t('catalog.expansion.edition')}
                                </dt>
                                <dd className="mt-2 text-sm font-medium">
                                    {edition
                                        ? languageName(
                                              edition.language.code,
                                              edition.language.name,
                                          )
                                        : t('catalog.expansion.coming-soon')}
                                    {edition && (
                                        <span className="mt-1 block text-xs font-normal text-muted-foreground">
                                            {statuses[edition.status]}
                                        </span>
                                    )}
                                </dd>
                            </div>
                            <div className="min-w-0 sm:px-5">
                                <dt className="text-xs text-muted-foreground">
                                    {t('catalog.expansion.official-code')}
                                </dt>
                                <dd className="mt-2 text-sm font-medium [overflow-wrap:anywhere]">
                                    {edition?.officialCode ??
                                        t('catalog.expansion.not-listed')}
                                </dd>
                            </div>
                        </dl>
                        {edition && (
                            <EditionReleases releases={edition.releases} />
                        )}
                    </div>
                </details>
                <section
                    aria-labelledby="edition-cards"
                    className="mt-6 space-y-5"
                >
                    <div className="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <h2
                            id="edition-cards"
                            className="font-display text-3xl font-bold"
                        >
                            {t('catalog.public-cards.title')}
                        </h2>
                        <p
                            role="status"
                            className="text-sm text-muted-foreground"
                        >
                            {tChoice('catalog.public-cards.count', cards.total)}
                        </p>
                    </div>
                    {edition && (
                        <CardFilters
                            key={expansion.url + ':' + edition.language.code}
                            cards={cards}
                            edition={edition.language.code}
                            url={contextualUrl}
                        />
                    )}
                    <CardGrid
                        cards={cards}
                        returnTo={url}
                        resetUrl={resetUrl}
                        catalogUrl={catalogUrl}
                    />
                </section>
                {expansion.related.length > 0 && (
                    <section className="mt-10">
                        <h2 className="font-display text-3xl font-bold">
                            {t('catalog.expansion.related-expansions')}
                        </h2>
                        <p className="mt-2 mb-5 text-sm text-muted-foreground">
                            {t('catalog.expansion.related-help')}
                        </p>
                        <div className="grid gap-4 md:grid-cols-2">
                            {expansion.related.map((item) => (
                                <ExpansionCard
                                    key={item.id}
                                    expansion={item}
                                    returnTo={catalogUrl}
                                />
                            ))}
                        </div>
                    </section>
                )}
            </article>
        </>
    );
}

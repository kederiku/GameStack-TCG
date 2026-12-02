import { getReturnTo, withReturnTo } from '@/lib/catalog-return';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import { Breadcrumbs } from '@/components/breadcrumbs';
import { CardAssembly } from '@/components/cards/card-assembly';
import { CardGallery } from '@/components/cards/card-gallery';
import {
    CardEditions,
    CardPrintingDetails,
} from '@/components/cards/card-printing-details';
import { CardRules, useCardLabel } from '@/components/cards/card-rules';
import {
    CardTextFallback,
    CardTraitBadges,
} from '@/components/cards/card-tile';
import { CardVariants } from '@/components/cards/card-variants';
import {
    cardViewQuery,
    cardViewUrl,
    selectCardView,
} from '@/components/cards/card-view-selection';
import { SegmentedPicker } from '@/components/segmented-picker';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useLocale } from '@/hooks/use-locale';
import { useLocalizedRoutes } from '@/hooks/use-localized-routes';
import type { CardDetail, CardSelection } from '@/types/cards';
import type { PublicGame } from '@/types/game';

export default function CardShow({
    currentGame,
    card,
}: {
    currentGame: PublicGame;
    card: CardDetail;
}) {
    const { t, languageName } = useLocale();
    const label = useCardLabel();
    const routes = useLocalizedRoutes();
    const selection = selectCardView(card, cardViewQuery(card.selected));
    const surface = card.surfaces.find(
        (item) => item.key === selection.sideKey,
    )!;
    const state = surface.states.find(
        (item) => item.key === selection.stateKey,
    )!;
    const placement = state.placements.find(
        (item) => item.key === selection.placementKey,
    );
    const reference = placement?.reference;
    const title = reference?.name.value ? reference.name : card.title;
    const distinctPrintingTitle =
        card.title.value !== null && card.title.value !== title.value;
    const { url } = usePage();
    const returnTo = getReturnTo(
        url,
        card.catalogEntries.map((entry) => entry.url),
        card.catalogEntries[0]?.url ?? currentGame.url,
        currentGame.url,
    );
    const catalogReturnTo = getReturnTo(
        returnTo,
        [currentGame.url],
        currentGame.url,
    );
    const returnedEdition = new URL(
        returnTo,
        'https://catalog.invalid',
    ).searchParams.get('edition');
    const edition =
        card.catalogEntries.find(
            (entry) =>
                entry.url.split('?')[0] === returnTo.split('?')[0] &&
                (!returnedEdition || entry.language.code === returnedEdition),
        ) ?? card.catalogEntries[0];
    const assembly = card.assemblies.find(
        (item) => item.key === selection.assemblyKey,
    );

    function showView(requested: CardSelection) {
        const next = selectCardView(card, cardViewQuery(requested));
        router.get(
            withReturnTo(cardViewUrl(card.url, next), returnTo),
            {},
            {
                preserveScroll: true,
                preserveState: true,
            },
        );
    }

    return (
        <>
            <Head
                title={`${card.title.value ?? card.key} — ${currentGame.name}`}
            />
            <div className="min-w-0 [overflow-wrap:anywhere]">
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
                        ...(edition
                            ? [
                                  {
                                      title:
                                          edition.expansionTitle.value ??
                                          edition.name,
                                      lang:
                                          edition.expansionTitle.language ??
                                          edition.language.code,
                                      href:
                                          edition.url.split('?')[0] ===
                                          returnTo.split('?')[0]
                                              ? returnTo
                                              : withReturnTo(
                                                    edition.url,
                                                    catalogReturnTo,
                                                ),
                                  },
                              ]
                            : []),
                        {
                            title: card.title.value ?? card.key,
                            lang: card.title.language ?? '',
                            href: '',
                        },
                    ]}
                />
            </div>
            {edition && (
                <Button asChild variant="ghost" className="mt-5 -ml-3">
                    <Link href={returnTo}>
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        {t('catalog.public-cards.back-to-edition')}
                    </Link>
                </Button>
            )}
            <article
                aria-labelledby="card-title"
                className="grid items-start gap-6 pt-5 pb-10 font-sans [overflow-wrap:anywhere] md:grid-cols-[minmax(0,260px)_minmax(0,1fr)] md:grid-rows-[auto_1fr] md:gap-x-7 md:gap-y-5 lg:grid-cols-[minmax(0,320px)_minmax(0,1fr)]"
            >
                <header className="min-w-0 space-y-3 md:col-start-2 md:row-start-1">
                    <div>
                        <h1
                            id="card-title"
                            lang={title.language ?? undefined}
                            className="font-display text-4xl leading-tight font-black [overflow-wrap:anywhere] uppercase sm:text-5xl"
                        >
                            {title.value ?? card.key}
                        </h1>
                        <CardTextFallback text={title} />
                    </div>
                    {reference?.subtitle.value && (
                        <div>
                            <p
                                lang={reference.subtitle.language ?? undefined}
                                className="font-medium"
                            >
                                {reference.subtitle.value}
                            </p>
                            <CardTextFallback text={reference.subtitle} />
                        </div>
                    )}
                    {distinctPrintingTitle && (
                        <div className="text-sm text-muted-foreground">
                            <p lang={card.title.language ?? undefined}>
                                {card.title.value}
                            </p>
                            <CardTextFallback text={card.title} />
                        </div>
                    )}
                    <div className="flex flex-wrap items-center gap-2">
                        {card.mainReference !== null && (
                            <Badge
                                variant="outline"
                                className="max-w-full whitespace-normal"
                            >
                                {card.mainReference}
                            </Badge>
                        )}
                        {card.printingDetails.languageMode === 'known' ? (
                            card.languages.map(({ code, name }) => (
                                <Badge
                                    key={code}
                                    variant="outline"
                                    className="max-w-full whitespace-normal"
                                >
                                    {languageName(code, name)}
                                </Badge>
                            ))
                        ) : (
                            <Badge variant="outline">
                                {t(
                                    card.printingDetails.languageMode ===
                                        'textless'
                                        ? 'catalog.public-cards.textless'
                                        : 'catalog.public-cards.unknown-language',
                                )}
                            </Badge>
                        )}
                        <CardTraitBadges traits={surface.traits} />
                        {placement?.role === 'visual-reference' && (
                            <Badge variant="outline">
                                {t('catalog.public-cards.visual-reference')}
                            </Badge>
                        )}
                        {placement?.fragmentKey && (
                            <Badge
                                variant="outline"
                                className="max-w-full whitespace-normal"
                            >
                                {t('catalog.public-cards.fragment')} ·{' '}
                                {label('slots', placement.fragmentKey)}
                            </Badge>
                        )}
                    </div>
                </header>
                <div className="min-w-0 space-y-4 md:col-start-1 md:row-span-2 md:row-start-1">
                    {card.surfaces.length > 1 && (
                        <SegmentedPicker
                            label={t('catalog.public-cards.side')}
                            value={selection.sideKey}
                            options={card.surfaces.map(({ key, label }) => ({
                                value: key,
                                label,
                            }))}
                            onValueChange={(side) =>
                                showView(
                                    selectCardView(card, {
                                        side,
                                        assembly:
                                            selection.assemblyKey ?? undefined,
                                    }),
                                )
                            }
                        />
                    )}
                    <CardGallery
                        surface={surface}
                        selection={selection}
                        onSelect={showView}
                    />
                    <CardPrintingDetails
                        returnTo={returnTo}
                        card={card}
                        selection={selection}
                        surface={surface}
                    />
                </div>
                <div className="min-w-0 space-y-6 md:col-start-2 md:row-start-2">
                    {placement && (
                        <CardRules
                            reference={placement.reference}
                            printedSnapshot={placement.printedSnapshot}
                        />
                    )}
                    <CardVariants
                        returnTo={returnTo}
                        variants={card.variants}
                        mechanicalFamily={card.mechanicalFamily}
                    />
                    {card.assemblies.length > 0 && (
                        <section className="space-y-3">
                            <h2 className="font-display text-2xl font-bold">
                                {t('catalog.public-cards.assembly')}
                            </h2>
                            <ul className="flex flex-wrap gap-2">
                                {card.assemblies.map((item) => (
                                    <li
                                        key={item.key}
                                        className="max-w-full min-w-0"
                                    >
                                        <Button
                                            asChild
                                            variant={
                                                item.key === assembly?.key
                                                    ? 'default'
                                                    : 'outline'
                                            }
                                            className="h-auto min-h-9 max-w-full whitespace-normal"
                                        >
                                            <Link
                                                href={withReturnTo(
                                                    cardViewUrl(card.url, {
                                                        ...selection,
                                                        assemblyKey: item.key,
                                                    }),
                                                    returnTo,
                                                )}
                                                aria-current={
                                                    item.key === assembly?.key
                                                        ? 'location'
                                                        : undefined
                                                }
                                                lang={
                                                    item.title.language ??
                                                    undefined
                                                }
                                            >
                                                {item.title.value ?? item.key}
                                            </Link>
                                        </Button>
                                    </li>
                                ))}
                            </ul>
                            {assembly && (
                                <CardAssembly
                                    assembly={assembly}
                                    returnTo={returnTo}
                                />
                            )}
                        </section>
                    )}
                    <CardEditions
                        returnTo={returnTo}
                        catalogReturnTo={catalogReturnTo}
                        catalogEntries={card.catalogEntries}
                        printingRelations={card.printingRelations}
                    />
                </div>
            </article>
        </>
    );
}

import { withReturnTo } from '@/lib/catalog-return';
import { Link } from '@inertiajs/react';
import { ChevronDown, Printer } from 'lucide-react';
import type { ReactNode } from 'react';
import { useCardLabel } from '@/components/cards/card-rules';
import { CardTextFallback } from '@/components/cards/card-tile';
import { cardViewUrl } from '@/components/cards/card-view-selection';
import { useCatalogLabels } from '@/components/catalog/use-catalog-labels';
import { Badge } from '@/components/ui/badge';
import { useLocale } from '@/hooks/use-locale';
import type {
    CardDetail,
    CardSelection,
    CardSurface,
    PublicCardSource,
} from '@/types/cards';

function Detail({ label, children }: { label: string; children: ReactNode }) {
    return (
        <div>
            <dt className="text-xs text-muted-foreground">{label}</dt>
            <dd className="mt-1 whitespace-pre-wrap">{children}</dd>
        </div>
    );
}

function Sources({ sources }: { sources: PublicCardSource[] }) {
    const { t, date, languageName } = useLocale();
    if (sources.length === 0) return null;

    return (
        <div className="space-y-2">
            <h3 className="font-semibold">{t('catalog.cards.sources')}</h3>
            <ul className="space-y-3">
                {sources.map(
                    ({ url, organization, kind, accessedOn, scope }, index) => (
                        <li
                            key={index}
                            className="text-xs text-muted-foreground"
                        >
                            <a
                                href={url}
                                className="text-sm text-brand-highlight hover:underline"
                            >
                                {organization}
                            </a>
                            <p className="mt-1">
                                {t(`catalog.cards.source_kinds.${kind}`)}
                                {' · '}
                                {t('catalog.cards.accessed_on')}{' '}
                                <time dateTime={accessedOn}>
                                    {date(accessedOn)}
                                </time>
                            </p>
                            {scope && (
                                <p className="mt-1">
                                    {[
                                        scope.field,
                                        scope.language &&
                                            languageName(scope.language),
                                        scope.market,
                                        scope.period,
                                    ]
                                        .filter(Boolean)
                                        .join(' · ')}
                                </p>
                            )}
                        </li>
                    ),
                )}
            </ul>
        </div>
    );
}

export function CardPrintingDetails({
    card,
    selection,
    surface,
    returnTo,
}: {
    card: CardDetail;
    selection: CardSelection;
    surface: CardSurface;
    returnTo?: string;
}) {
    const { t, languageName } = useLocale();
    const label = useCardLabel();
    const { printingDetails: details } = card;

    return (
        <details
            id="card-printing-details"
            className="group scroll-mt-6 rounded-xl border border-border bg-card [overflow-wrap:anywhere]"
        >
            <summary className="flex cursor-pointer list-none items-center gap-2 rounded-xl p-4 text-sm font-medium focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-hidden [&::-webkit-details-marker]:hidden">
                <Printer
                    className="size-4 shrink-0 text-brand-highlight"
                    aria-hidden="true"
                />
                {t('catalog.public-cards.printing-details')}
                <ChevronDown
                    className="ml-auto size-4 shrink-0 text-muted-foreground group-open:rotate-180"
                    aria-hidden="true"
                />
            </summary>
            <div className="space-y-5 border-t border-border p-4 text-sm">
                <dl className="grid gap-3">
                    <Detail label={t('catalog.public-cards.physical-object')}>
                        {label('objects', details.objectType)}
                    </Detail>
                    <Detail label={t('catalog.public-cards.printed-language')}>
                        {details.languageMode === 'known'
                            ? card.languages
                                  .map(({ code, name }) =>
                                      languageName(code, name),
                                  )
                                  .join(' · ')
                            : t(`catalog.public-cards.${details.languageMode}`)}
                    </Detail>
                    {details.widthMm !== null && details.heightMm !== null ? (
                        <Detail label={t('catalog.public-cards.dimensions')}>
                            {details.widthMm} × {details.heightMm} mm
                        </Detail>
                    ) : (
                        <>
                            {details.widthMm !== null && (
                                <Detail label={t('catalog.public-cards.width')}>
                                    {details.widthMm} mm
                                </Detail>
                            )}
                            {details.heightMm !== null && (
                                <Detail
                                    label={t('catalog.public-cards.height')}
                                >
                                    {details.heightMm} mm
                                </Detail>
                            )}
                        </>
                    )}
                    {details.material !== null && (
                        <Detail label={t('catalog.public-cards.material')}>
                            {details.material}
                        </Detail>
                    )}
                    {details.printQuantity !== null && (
                        <Detail label={t('catalog.public-cards.quantity')}>
                            {details.printQuantity}
                        </Detail>
                    )}
                    {surface.illustrationCredit !== null && (
                        <Detail label={t('catalog.public-cards.illustration')}>
                            {surface.illustrationCredit}
                        </Detail>
                    )}
                    {surface.traits.map((trait) => (
                        <Detail
                            key={trait.dimension + ':' + trait.key}
                            label={label('traits', trait.dimension)}
                        >
                            {trait.name}
                        </Detail>
                    ))}
                    {details.notes !== null && (
                        <Detail label={t('catalog.public-cards.notes')}>
                            {details.notes}
                        </Detail>
                    )}
                </dl>
                {card.references.length > 0 && (
                    <div className="space-y-2">
                        <h3 className="font-semibold">
                            {t('catalog.public-cards.references')}
                        </h3>
                        <ul className="space-y-3">
                            {card.references.map((reference, index) => {
                                const {
                                    placement,
                                    namespace,
                                    type,
                                    value,
                                    denominator,
                                    isPrimary,
                                } = reference;
                                const identifier =
                                    denominator === null
                                        ? value
                                        : value + '/' + denominator;
                                const side = card.surfaces.find(
                                    (item) => item.key === placement?.sideKey,
                                );
                                const state = side?.states.find(
                                    (item) => item.key === placement?.stateKey,
                                );
                                const part = state?.placements.find(
                                    (item) =>
                                        item.key === placement?.placementKey,
                                );

                                return (
                                    <li key={index} className="space-y-1">
                                        <p className="text-xs text-muted-foreground">
                                            {[
                                                label('reference-types', type),
                                                namespace,
                                            ]
                                                .filter(Boolean)
                                                .join(' · ')}
                                        </p>
                                        <div className="flex flex-wrap items-baseline gap-2">
                                            {placement ? (
                                                <Link
                                                    preserveScroll
                                                    preserveState
                                                    href={withReturnTo(
                                                        cardViewUrl(card.url, {
                                                            ...selection,
                                                            ...placement,
                                                        }),
                                                        returnTo,
                                                    )}
                                                    className="text-brand-highlight hover:underline"
                                                >
                                                    {identifier}
                                                </Link>
                                            ) : (
                                                identifier
                                            )}
                                            {isPrimary && (
                                                <Badge variant="secondary">
                                                    {t(
                                                        'catalog.public-cards.primary-reference',
                                                    )}
                                                </Badge>
                                            )}
                                        </div>
                                        {placement ? (
                                            <p className="text-xs text-muted-foreground">
                                                {side?.label ??
                                                    placement.sideKey}
                                                {' · '}
                                                <span
                                                    lang={
                                                        state?.label.language ??
                                                        undefined
                                                    }
                                                >
                                                    {state?.label.value ??
                                                        placement.stateKey}
                                                </span>
                                                {' · '}
                                                <span
                                                    lang={
                                                        part?.reference.name
                                                            .language ??
                                                        undefined
                                                    }
                                                >
                                                    {part?.reference.name
                                                        .value ??
                                                        placement.placementKey}
                                                </span>
                                            </p>
                                        ) : (
                                            <p className="text-xs text-muted-foreground">
                                                {t(
                                                    'catalog.public-cards.whole-printing',
                                                )}
                                            </p>
                                        )}
                                    </li>
                                );
                            })}
                        </ul>
                    </div>
                )}
                <Sources sources={card.sources} />
            </div>
        </details>
    );
}

export function CardEditions({
    catalogEntries,
    printingRelations,
    returnTo,
    catalogReturnTo,
}: Pick<CardDetail, 'catalogEntries' | 'printingRelations'> & {
    returnTo?: string;
    catalogReturnTo?: string;
}) {
    const { t, date, languageName } = useLocale();
    const { channels, statuses } = useCatalogLabels();

    return (
        <>
            {catalogEntries.length > 0 && (
                <section className="space-y-3 [overflow-wrap:anywhere]">
                    <h2 className="font-display text-2xl font-bold">
                        {t('catalog.public-cards.editions')}
                    </h2>
                    <ul className="divide-y divide-border rounded-xl border border-border bg-card">
                        {catalogEntries.map(
                            ({
                                name,
                                language,
                                expansionTitle,
                                url,
                                distributions,
                            }) => (
                                <li key={url} className="space-y-3 p-4">
                                    <h3 className="font-semibold">
                                        <Link
                                            href={withReturnTo(
                                                url,
                                                catalogReturnTo,
                                            )}
                                            className="text-brand-highlight hover:underline"
                                        >
                                            <span
                                                lang={
                                                    expansionTitle.language ??
                                                    undefined
                                                }
                                            >
                                                {expansionTitle.value ?? name}
                                            </span>
                                        </Link>
                                        <CardTextFallback
                                            text={expansionTitle}
                                        />
                                    </h3>
                                    <p className="text-sm text-muted-foreground">
                                        <span lang={language.code}>{name}</span>
                                        {' · '}
                                        {languageName(
                                            language.code,
                                            language.name,
                                        )}
                                    </p>
                                    {distributions.length > 0 && (
                                        <ul className="divide-y divide-border border-t border-border">
                                            {distributions.map(
                                                (item, index) => (
                                                    <li
                                                        key={index}
                                                        className="space-y-2 py-3 last:pb-0"
                                                    >
                                                        <div className="flex flex-wrap items-baseline gap-x-3 gap-y-1 text-sm">
                                                            {[
                                                                item.market
                                                                    ?.name,
                                                                item.channel &&
                                                                    channels[
                                                                        item
                                                                            .channel
                                                                    ],
                                                            ]
                                                                .filter(Boolean)
                                                                .join(' · ')}
                                                            {item.releasedOn && (
                                                                <time
                                                                    dateTime={
                                                                        item.releasedOn
                                                                    }
                                                                >
                                                                    {date(
                                                                        item.releasedOn,
                                                                    )}
                                                                </time>
                                                            )}
                                                            {item
                                                                .announcedPeriod
                                                                .value !==
                                                                null && (
                                                                <div>
                                                                    <span
                                                                        lang={
                                                                            item
                                                                                .announcedPeriod
                                                                                .language ??
                                                                            undefined
                                                                        }
                                                                    >
                                                                        {
                                                                            item
                                                                                .announcedPeriod
                                                                                .value
                                                                        }
                                                                    </span>
                                                                    <CardTextFallback
                                                                        text={
                                                                            item.announcedPeriod
                                                                        }
                                                                    />
                                                                </div>
                                                            )}
                                                            {item.status && (
                                                                <Badge variant="secondary">
                                                                    {
                                                                        statuses[
                                                                            item
                                                                                .status
                                                                        ]
                                                                    }
                                                                </Badge>
                                                            )}
                                                        </div>
                                                        {item.product && (
                                                            <p className="text-sm">
                                                                {item.product}
                                                            </p>
                                                        )}
                                                        {item.notes && (
                                                            <p className="text-sm whitespace-pre-wrap text-muted-foreground">
                                                                {item.notes}
                                                            </p>
                                                        )}
                                                        {item.sourceUrl && (
                                                            <a
                                                                href={
                                                                    item.sourceUrl
                                                                }
                                                                className="text-sm text-brand-highlight hover:underline"
                                                            >
                                                                {t(
                                                                    'catalog.public-cards.distribution-source',
                                                                )}
                                                            </a>
                                                        )}
                                                        <Sources
                                                            sources={
                                                                item.sources
                                                            }
                                                        />
                                                    </li>
                                                ),
                                            )}
                                        </ul>
                                    )}
                                </li>
                            ),
                        )}
                    </ul>
                </section>
            )}
            {printingRelations.length > 0 && (
                <section className="space-y-3 [overflow-wrap:anywhere]">
                    <h2 className="font-display text-2xl font-bold">
                        {t('catalog.public-cards.printing-relations')}
                    </h2>
                    <ul className="divide-y divide-border rounded-xl border border-border bg-card">
                        {printingRelations.map(
                            ({ type, printing, notes, sources }, index) => (
                                <li
                                    key={index}
                                    className="space-y-2 p-4 text-sm"
                                >
                                    <Badge variant="secondary">
                                        {t(`catalog.public-cards.${type}`)}
                                    </Badge>
                                    <p>
                                        <Link
                                            href={withReturnTo(
                                                printing.url,
                                                returnTo,
                                            )}
                                            lang={
                                                printing.title.language ??
                                                undefined
                                            }
                                            className="font-medium text-brand-highlight hover:underline"
                                        >
                                            {printing.title.value ??
                                                printing.key}
                                        </Link>
                                        <CardTextFallback
                                            text={printing.title}
                                        />
                                    </p>
                                    {notes && (
                                        <p className="whitespace-pre-wrap text-muted-foreground">
                                            {notes}
                                        </p>
                                    )}
                                    <Sources sources={sources} />
                                </li>
                            ),
                        )}
                    </ul>
                </section>
            )}
        </>
    );
}

import { withReturnTo } from '@/lib/catalog-return';
import { Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import {
    CardTextFallback,
    CardTraitBadges,
} from '@/components/cards/card-tile';
import { useLocale } from '@/hooks/use-locale';
import type { CardDetail, CardEditionLink, CardSummary } from '@/types/cards';

function PrintingLink({
    printing,
    returnTo,
}: {
    printing: CardSummary;
    returnTo?: string;
}) {
    const { languageName } = useLocale();

    return (
        <Link
            href={withReturnTo(printing.url, returnTo)}
            className="group block h-full min-w-0 space-y-2 rounded-xl border border-border bg-card p-4 [overflow-wrap:anywhere] hover:border-primary/60 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-hidden"
        >
            <div className="flex items-start gap-3">
                <p className="min-w-0 flex-1 font-medium">
                    <span lang={printing.title.language ?? undefined}>
                        {printing.title.value ?? printing.key}
                    </span>
                    <CardTextFallback text={printing.title} />
                </p>
                <ArrowRight
                    className="mt-1 size-4 shrink-0 text-muted-foreground group-hover:text-brand-highlight group-focus-visible:text-brand-highlight"
                    aria-hidden="true"
                />
            </div>
            {(printing.mainReference || printing.languages.length > 0) && (
                <p className="text-xs text-muted-foreground">
                    {[
                        printing.mainReference,
                        ...printing.languages.map(({ code, name }) =>
                            languageName(code, name),
                        ),
                    ]
                        .filter(Boolean)
                        .join(' · ')}
                </p>
            )}
            {printing.traits.length > 0 && (
                <div className="flex flex-wrap gap-1">
                    <CardTraitBadges traits={printing.traits} />
                </div>
            )}
        </Link>
    );
}

export function CardVariants({
    returnTo,
    variants,
    mechanicalFamily,
}: Pick<CardDetail, 'variants' | 'mechanicalFamily'> & { returnTo?: string }) {
    const { t, languageName } = useLocale();
    const byEdition = new Map<
        string,
        { edition: CardEditionLink; printings: CardSummary[] }
    >();

    for (const { printing, editions } of variants) {
        for (const edition of editions) {
            const group = byEdition.get(edition.url);
            if (group) {
                group.printings.push(printing);
            } else {
                byEdition.set(edition.url, { edition, printings: [printing] });
            }
        }
    }

    return (
        <>
            {byEdition.size > 0 && (
                <section id="card-variants" className="scroll-mt-6 space-y-4">
                    <h2 className="font-display text-2xl font-bold">
                        {t('catalog.public-cards.variants')}
                    </h2>
                    {Array.from(byEdition, ([url, { edition, printings }]) => (
                        <div key={url} className="space-y-2">
                            <h3 className="text-sm font-medium [overflow-wrap:anywhere] text-muted-foreground">
                                {edition.expansionTitle.value &&
                                    edition.expansionTitle.value !==
                                        edition.name && (
                                        <>
                                            <span
                                                lang={
                                                    edition.expansionTitle
                                                        .language ?? undefined
                                                }
                                            >
                                                {edition.expansionTitle.value}
                                            </span>
                                            {' · '}
                                        </>
                                    )}
                                <span lang={edition.language.code}>
                                    {edition.name}
                                </span>
                                {' · '}
                                {languageName(
                                    edition.language.code,
                                    edition.language.name,
                                )}
                                <CardTextFallback
                                    text={edition.expansionTitle}
                                />
                            </h3>
                            <ul className="grid gap-3 sm:grid-cols-2">
                                {printings.map((printing) => (
                                    <li key={printing.key} className="min-w-0">
                                        <PrintingLink
                                            printing={printing}
                                            returnTo={returnTo}
                                        />
                                    </li>
                                ))}
                            </ul>
                        </div>
                    ))}
                </section>
            )}
            {mechanicalFamily.length > 0 && (
                <section className="space-y-3">
                    <h2 className="font-display text-2xl font-bold">
                        {t('catalog.public-cards.mechanical-family')}
                    </h2>
                    <ul className="grid gap-3 sm:grid-cols-2">
                        {mechanicalFamily.map((printing) => (
                            <li key={printing.key} className="min-w-0">
                                <PrintingLink
                                    printing={printing}
                                    returnTo={returnTo}
                                />
                            </li>
                        ))}
                    </ul>
                </section>
            )}
        </>
    );
}

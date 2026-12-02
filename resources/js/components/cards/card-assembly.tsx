import { CardImage } from '@/components/cards/card-image';
import { withReturnTo } from '@/lib/catalog-return';
import { Link } from '@inertiajs/react';
import { CardImages } from '@/components/cards/card-gallery';
import { CardRules, useCardLabel } from '@/components/cards/card-rules';
import { CardTextFallback } from '@/components/cards/card-tile';
import { Badge } from '@/components/ui/badge';
import { useLocale } from '@/hooks/use-locale';
import type { CardAssemblyView } from '@/types/cards';

export function CardAssembly({
    assembly,
    returnTo,
}: {
    assembly: CardAssemblyView;
    returnTo?: string;
}) {
    const { t } = useLocale();
    const label = useCardLabel();
    const id = `assembly-${assembly.key}`;

    return (
        <section
            id={id}
            aria-labelledby={`assembly-title-${assembly.key}`}
            className="scroll-mt-24 space-y-5 rounded-xl border border-border bg-card p-4 [overflow-wrap:anywhere] sm:p-5"
        >
            <div className="space-y-2">
                <Badge variant="secondary">
                    {t(`catalog.public-cards.${assembly.kind}`)}
                </Badge>
                <h3
                    id={`assembly-title-${assembly.key}`}
                    lang={assembly.title.language ?? undefined}
                    className="font-display text-2xl font-bold"
                >
                    {assembly.title.value ?? assembly.key}
                </h3>
                <CardTextFallback text={assembly.title} />
            </div>
            {assembly.images.length > 0 && (
                <CardImages key={assembly.key} images={assembly.images} />
            )}
            <div className="space-y-3">
                <h4 className="font-semibold">
                    {t('catalog.public-cards.assembly-pieces')}
                </h4>
                <ul className="grid gap-3 sm:grid-cols-2">
                    {assembly.members.map(
                        ({ slot, orientation, printing, placement }) => (
                            <li key={slot} className="min-w-0">
                                <Link
                                    href={withReturnTo(
                                        placement?.url ?? printing.url,
                                        returnTo,
                                    )}
                                    className="flex h-full min-w-0 items-center gap-3 rounded-lg border border-border p-3 hover:border-primary/60 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-hidden"
                                >
                                    {assembly.images.length === 0 &&
                                        placement?.image && (
                                            <CardImage
                                                image={placement.image}
                                                loading="lazy"
                                                compact
                                                className="size-14 shrink-0"
                                            />
                                        )}
                                    <div className="min-w-0 space-y-1">
                                        <p className="text-xs text-muted-foreground">
                                            {label('slots', slot)} ·{' '}
                                            {t(
                                                'catalog.public-cards.orientation',
                                                {
                                                    degrees: orientation,
                                                },
                                            )}
                                        </p>
                                        <p
                                            className="text-sm font-medium"
                                            lang={
                                                printing.title.language ??
                                                undefined
                                            }
                                        >
                                            {printing.title.value ??
                                                printing.key}
                                        </p>
                                        {printing.mainReference && (
                                            <p className="text-xs text-muted-foreground">
                                                {printing.mainReference}
                                            </p>
                                        )}
                                        <CardTextFallback
                                            text={printing.title}
                                        />
                                    </div>
                                </Link>
                            </li>
                        ),
                    )}
                </ul>
            </div>
            {assembly.result.length > 0 && (
                <div className="space-y-4">
                    <h4 className="font-display text-2xl font-bold">
                        {t('catalog.public-cards.result')}
                    </h4>
                    {assembly.result.map((part, index) => (
                        <div key={index} className="space-y-3">
                            {part.name.value !== null && (
                                <div>
                                    <h5
                                        className="font-semibold"
                                        lang={part.name.language ?? undefined}
                                    >
                                        {part.name.value}
                                    </h5>
                                    <CardTextFallback text={part.name} />
                                </div>
                            )}
                            {part.subtitle.value !== null && (
                                <div className="text-sm text-muted-foreground">
                                    <p
                                        lang={
                                            part.subtitle.language ?? undefined
                                        }
                                    >
                                        {part.subtitle.value}
                                    </p>
                                    <CardTextFallback text={part.subtitle} />
                                </div>
                            )}
                            <CardRules
                                reference={part}
                                printedSnapshot={null}
                            />
                        </div>
                    ))}
                </div>
            )}
        </section>
    );
}

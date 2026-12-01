import { Link } from '@inertiajs/react';
import { ImageOff } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';
import type {
    CardSummary,
    LocalizedText,
    PublicCardTrait,
} from '@/types/cards';

export function CardTextFallback({
    text,
    className,
}: {
    text: LocalizedText;
    className?: string;
}) {
    const { t, languageName } = useLocale();

    return text.fallback && text.language ? (
        <span
            className={cn(
                'mt-1 block text-xs font-normal text-muted-foreground not-italic',
                className,
            )}
        >
            {t('catalog.public-cards.fallback', {
                language: languageName(text.language),
            })}
        </span>
    ) : null;
}

export function CardTraitBadges({ traits }: { traits: PublicCardTrait[] }) {
    return traits.map((trait) => (
        <Badge
            key={trait.dimension + ':' + trait.key}
            variant="secondary"
            className="max-w-full [overflow-wrap:anywhere] whitespace-normal"
        >
            {trait.name}
        </Badge>
    ));
}

export function CardTile({ printing }: { printing: CardSummary }) {
    const { t, languageName } = useLocale();
    return (
        <Link
            href={printing.url}
            className="group flex h-full min-w-0 flex-col overflow-hidden rounded-xl border border-border bg-card transition-colors hover:border-primary/60 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-hidden"
        >
            <div className="flex aspect-3/4 items-center justify-center bg-muted/40 p-3 sm:p-4">
                {printing.image ? (
                    <img
                        src={printing.image.url}
                        alt={printing.image.alt}
                        loading="lazy"
                        decoding="async"
                        className="size-full object-contain"
                    />
                ) : (
                    <div className="grid justify-items-center gap-2 text-center text-xs text-muted-foreground">
                        <ImageOff className="size-5" aria-hidden="true" />
                        {t('catalog.public-cards.no-image')}
                    </div>
                )}
            </div>
            <div className="space-y-2 p-3 sm:p-4">
                <h3
                    className="font-display text-xl leading-tight font-bold [overflow-wrap:anywhere] group-hover:text-brand-highlight"
                    lang={printing.title.language ?? undefined}
                >
                    {printing.title.value ?? printing.key}
                </h3>
                <CardTextFallback text={printing.title} />
                {(printing.mainReference || printing.languages.length > 0) && (
                    <p className="text-xs [overflow-wrap:anywhere] text-muted-foreground">
                        {[
                            printing.mainReference,
                            ...printing.languages.map((language) =>
                                languageName(language.code, language.name),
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
            </div>
        </Link>
    );
}

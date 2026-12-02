import { ImageOff } from 'lucide-react';
import { useState } from 'react';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';
import type { PublicCardImage } from '@/types/cards';

/** The parent reserves the frame; every format is contained without cropping. */
export function CardImage({
    image,
    className,
    compact = false,
    loading,
    onError,
}: {
    image: Pick<PublicCardImage, 'url' | 'alt'> | null;
    className?: string;
    compact?: boolean;
    loading?: 'lazy' | 'eager';
    onError?: () => void;
}) {
    const { t } = useLocale();
    const [failedSource, setFailedSource] = useState<string>();
    const failed = Boolean(image && image.url === failedSource);
    return (
        <span className={cn('relative block', className)}>
            {image && !failed ? (
                <img
                    src={image.url}
                    alt={image.alt}
                    loading={loading}
                    decoding="async"
                    className="absolute inset-0 size-full object-contain"
                    onError={() => {
                        setFailedSource(image.url);
                        onError?.();
                    }}
                />
            ) : (
                <span
                    className="absolute inset-0 flex flex-col items-center justify-center gap-2 p-2 text-center text-xs whitespace-normal text-muted-foreground"
                    aria-hidden={compact || undefined}
                >
                    <ImageOff className="size-5 shrink-0" aria-hidden="true" />
                    {!compact &&
                        t(
                            failed
                                ? 'catalog.public-cards.image-unavailable'
                                : 'catalog.public-cards.no-image',
                        )}
                </span>
            )}
        </span>
    );
}

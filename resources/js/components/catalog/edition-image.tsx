import { Layers2 } from 'lucide-react';
import { useState } from 'react';
import { cn } from '@/lib/utils';

export function EditionImage({
    imageUrl,
    className,
    fallbackClassName,
}: {
    imageUrl: string | null;
    className?: string;
    fallbackClassName?: string;
}) {
    const [failedSource, setFailedSource] = useState<string | null>(null);
    const hasImage = Boolean(imageUrl && failedSource !== imageUrl);
    return (
        <div
            aria-hidden="true"
            className={cn(
                'flex shrink-0 items-center justify-center bg-secondary/30 p-4',
                className,
                !hasImage && fallbackClassName,
            )}
        >
            {hasImage ? (
                <img
                    src={imageUrl ?? undefined}
                    alt=""
                    loading="lazy"
                    className="max-h-full max-w-full object-contain"
                    onError={() => setFailedSource(imageUrl)}
                />
            ) : (
                <Layers2 className="size-9 stroke-1 text-muted-foreground/60" />
            )}
        </div>
    );
}

import { CardImage } from '@/components/cards/card-image';
import { ImageOff, ZoomIn } from 'lucide-react';
import { useState } from 'react';
import { CardTextFallback } from '@/components/cards/card-tile';
import { EmptyState } from '@/components/empty-state';
import { SegmentedPicker } from '@/components/segmented-picker';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { useLocale } from '@/hooks/use-locale';
import type {
    CardSelection,
    CardSurface,
    PublicCardImage,
} from '@/types/cards';

export function CardImages({ images }: { images: PublicCardImage[] }) {
    const { t } = useLocale();
    const [imageIndex, setImageIndex] = useState(0);
    const [failedSource, setFailedSource] = useState<string>();
    const image = images[imageIndex] ?? images[0];

    if (!image) {
        return (
            <EmptyState
                icon={ImageOff}
                title={t('catalog.public-cards.no-image')}
                description={t('catalog.public-cards.no-image-detail')}
                titleAs="h2"
                className="min-h-64 justify-center"
            />
        );
    }

    const failed = failedSource === image.url;
    const zoomLabel = t('catalog.public-cards.zoom');

    return (
        <figure className="min-w-0 space-y-3">
            <Dialog>
                <DialogTrigger asChild>
                    <Button
                        type="button"
                        variant="outline"
                        disabled={failed}
                        aria-label={
                            failed
                                ? t('catalog.public-cards.image-unavailable')
                                : image.alt
                                  ? t('catalog.public-cards.zoom-alt', {
                                        name: image.alt,
                                    })
                                  : zoomLabel
                        }
                        className="group flex h-auto w-full cursor-zoom-in flex-col gap-3 rounded-2xl bg-card p-4 whitespace-normal hover:border-primary/60 hover:bg-card disabled:opacity-100 sm:p-5"
                    >
                        <CardImage
                            image={image}
                            className="aspect-3/4 w-full max-w-[21rem]"
                            onError={() => setFailedSource(image.url)}
                        />
                        <span
                            aria-hidden={failed || undefined}
                            className={`flex items-center gap-2 text-xs text-brand-highlight underline-offset-4 group-hover:underline group-focus-visible:underline ${failed ? 'invisible' : ''}`}
                        >
                            <ZoomIn className="size-4" aria-hidden="true" />
                            {zoomLabel}
                        </span>
                    </Button>
                </DialogTrigger>
                <DialogContent
                    className="sm:max-w-3xl"
                    aria-describedby={undefined}
                >
                    <DialogTitle className="normal-case">
                        {image.alt || zoomLabel}
                    </DialogTitle>
                    <CardImage
                        image={image}
                        className="h-[72dvh] w-full"
                        onError={() => setFailedSource(image.url)}
                    />
                </DialogContent>
            </Dialog>
            {images.length > 1 && (
                <div className="flex flex-wrap gap-2">
                    {images.map((item, index) => (
                        <Button
                            key={index}
                            type="button"
                            size="icon"
                            variant={
                                index === imageIndex ? 'default' : 'outline'
                            }
                            aria-pressed={index === imageIndex}
                            aria-label={t('catalog.public-cards.image-number', {
                                number: index + 1,
                            })}
                            className="size-12 p-1"
                            onClick={() => setImageIndex(index)}
                        >
                            <CardImage
                                image={{ ...item, alt: '' }}
                                loading="lazy"
                                compact
                                className="size-full"
                            />
                        </Button>
                    ))}
                </div>
            )}
            {(image.credit || image.kind === 'demonstration') && (
                <figcaption className="space-y-1 px-1 text-xs [overflow-wrap:anywhere] text-muted-foreground">
                    {image.kind === 'demonstration' && (
                        <p>{t('catalog.public-cards.demonstration')}</p>
                    )}
                    {image.credit && (
                        <p>
                            {t('catalog.public-cards.image-credit')} ·{' '}
                            {image.credit}
                        </p>
                    )}
                </figcaption>
            )}
        </figure>
    );
}

export function CardGallery({
    surface,
    selection,
    onSelect,
}: {
    surface: CardSurface;
    selection: CardSelection;
    onSelect: (selection: CardSelection) => void;
}) {
    const { t } = useLocale();
    const state = surface.states.find(
        (item) => item.key === selection.stateKey,
    )!;

    return (
        <div className="min-w-0 space-y-4">
            <CardImages
                key={surface.key + ':' + state.key}
                images={state.images}
            />
            {surface.states.length > 1 && (
                <SegmentedPicker
                    label={t('catalog.public-cards.state')}
                    value={state.key}
                    options={surface.states.map(({ key, label }) => ({
                        value: key,
                        label: label.value ?? key,
                        lang: label.language ?? undefined,
                        caption:
                            label.fallback && label.language ? (
                                <CardTextFallback
                                    text={label}
                                    className="text-inherit"
                                />
                            ) : undefined,
                    }))}
                    onValueChange={(stateKey) =>
                        onSelect({ ...selection, stateKey, placementKey: null })
                    }
                />
            )}
            {state.placements.length > 1 && (
                <SegmentedPicker
                    label={t('catalog.public-cards.part')}
                    value={selection.placementKey ?? ''}
                    options={state.placements.map(({ key, reference }) => ({
                        value: key,
                        label: reference.name.value ?? key,
                        lang: reference.name.language ?? undefined,
                        caption:
                            reference.name.fallback &&
                            reference.name.language ? (
                                <CardTextFallback
                                    text={reference.name}
                                    className="text-inherit"
                                />
                            ) : undefined,
                    }))}
                    onValueChange={(placementKey) =>
                        onSelect({ ...selection, placementKey })
                    }
                />
            )}
        </div>
    );
}

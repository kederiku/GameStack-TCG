import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { useLocale } from '@/hooks/use-locale';

export function CatalogPagination({
    label,
    currentPage,
    lastPage,
    previous,
    next,
}: {
    label: string;
    currentPage: number;
    lastPage: number;
    previous: string | null;
    next: string | null;
}) {
    const { t } = useLocale();

    if (lastPage <= 1) return null;

    return (
        <nav
            aria-label={label}
            className="flex flex-wrap items-center justify-center gap-4 border-t border-border pt-7"
        >
            {previous ? (
                <Button asChild variant="secondary">
                    <Link href={previous}>{t('catalog.show.previous')}</Link>
                </Button>
            ) : (
                <Button variant="secondary" disabled>
                    {t('catalog.show.previous')}
                </Button>
            )}
            <span className="text-xs text-muted-foreground">
                {t('catalog.show.page')} {currentPage} / {lastPage}
            </span>
            {next ? (
                <Button asChild variant="secondary">
                    <Link href={next}>{t('catalog.show.next')}</Link>
                </Button>
            ) : (
                <Button variant="secondary" disabled>
                    {t('catalog.show.next')}
                </Button>
            )}
        </nav>
    );
}

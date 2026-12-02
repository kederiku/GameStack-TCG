import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Layers2 } from 'lucide-react';
import { CardTile } from '@/components/cards/card-tile';
import { EmptyState } from '@/components/empty-state';
import { CatalogPagination } from '@/components/catalog/catalog-pagination';
import { useLocale } from '@/hooks/use-locale';
import type { CardPage } from '@/types/cards';

export function CardGrid({
    cards,
    returnTo,
    resetUrl,
    catalogUrl,
}: {
    cards: CardPage;
    returnTo?: string;
    resetUrl?: string;
    catalogUrl?: string;
}) {
    const { t } = useLocale();
    const { filters } = cards;
    const filtered = Boolean(
        filters.q || filters.cardLanguage || filters.rarity || filters.finish,
    );

    if (cards.data.length === 0) {
        return (
            <EmptyState
                icon={Layers2}
                title={t(
                    filtered
                        ? 'catalog.public-cards.no-results'
                        : 'catalog.public-cards.no-cards',
                )}
                description={t(
                    filtered
                        ? 'catalog.public-cards.filter-help'
                        : 'catalog.public-cards.empty-edition',
                )}
            >
                {filtered && resetUrl && (
                    <Button asChild variant="outline">
                        <Link href={resetUrl} preserveScroll>
                            {t('catalog.show.reset-filters')}
                        </Link>
                    </Button>
                )}
                {!filtered && catalogUrl && (
                    <Button asChild variant="outline">
                        <Link href={catalogUrl}>
                            {t('catalog.expansion.all-expansions')}
                        </Link>
                    </Button>
                )}
            </EmptyState>
        );
    }

    return (
        <>
            <ul className="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-5 xl:grid-cols-6">
                {cards.data.map((printing) => (
                    <li key={printing.key} className="min-w-0">
                        <CardTile printing={printing} returnTo={returnTo} />
                    </li>
                ))}
            </ul>
            <CatalogPagination
                label={t('catalog.public-cards.pagination')}
                currentPage={cards.currentPage}
                lastPage={cards.lastPage}
                previous={cards.links[0]?.url ?? null}
                next={cards.links.at(-1)?.url ?? null}
            />
        </>
    );
}

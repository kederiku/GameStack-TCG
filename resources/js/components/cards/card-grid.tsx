import { Link } from '@inertiajs/react';
import { Layers2 } from 'lucide-react';
import { CardTile } from '@/components/cards/card-tile';
import { EmptyState } from '@/components/empty-state';
import { Button } from '@/components/ui/button';
import { useLocale } from '@/hooks/use-locale';
import type { CardPage } from '@/types/cards';

export function CardGrid({ cards }: { cards: CardPage }) {
    const { t } = useLocale();
    const { filters } = cards;
    const filtered = Boolean(
        filters.q || filters.cardLanguage || filters.rarity || filters.finish,
    );
    const previous = cards.links[0]?.url;
    const next = cards.links.at(-1)?.url;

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
            />
        );
    }

    return (
        <>
            <ul className="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-5 xl:grid-cols-6">
                {cards.data.map((printing) => (
                    <li key={printing.key} className="min-w-0">
                        <CardTile printing={printing} />
                    </li>
                ))}
            </ul>
            {cards.lastPage > 1 && (
                <nav
                    aria-label={t('catalog.public-cards.pagination')}
                    className="flex flex-wrap items-center justify-center gap-4 border-t border-border pt-7"
                >
                    {previous ? (
                        <Button asChild variant="secondary">
                            <Link href={previous}>
                                {t('catalog.show.previous')}
                            </Link>
                        </Button>
                    ) : (
                        <Button variant="secondary" disabled>
                            {t('catalog.show.previous')}
                        </Button>
                    )}
                    <span className="text-xs text-muted-foreground">
                        {t('catalog.show.page')} {cards.currentPage} /{' '}
                        {cards.lastPage}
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
            )}
        </>
    );
}

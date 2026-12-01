import { Badge } from '@/components/ui/badge';
import { useLocale } from '@/hooks/use-locale';
import type { CostComponent } from '@/types/cards';

export function CardCost({ components }: { components: CostComponent[] }) {
    const { t } = useLocale();

    if (components.length === 0) {
        return t('catalog.public-cards.empty-value');
    }

    return (
        <ul className="flex flex-wrap gap-2">
            {components.map(({ kind, symbol, quantity, condition }, index) => (
                <li key={index} className="min-w-0">
                    <Badge
                        variant="outline"
                        className="inline-flex max-w-full flex-wrap justify-start gap-x-1 [overflow-wrap:anywhere] whitespace-normal"
                    >
                        <span className="sr-only">
                            {t(`catalog.cards.cost_kinds.${kind}`)}
                        </span>
                        {quantity !== null && <span>{quantity} ×</span>}
                        <span>{symbol}</span>
                        {condition !== null && (
                            <span className="font-normal text-muted-foreground">
                                ({condition})
                            </span>
                        )}
                    </Badge>
                </li>
            ))}
        </ul>
    );
}

import { Head } from '@inertiajs/react';
import type { CardDetail } from '@/types/cards';
import type { PublicGame } from '@/types/game';

export default function CardShow({
    currentGame,
    card,
}: {
    currentGame: PublicGame;
    card: CardDetail;
}) {
    const title = card.title.value ?? card.key;

    return (
        <article>
            <Head title={`${title} — ${currentGame.name}`} />
            <h1
                lang={card.title.language ?? undefined}
                className="font-display text-4xl font-semibold"
            >
                {title}
            </h1>
        </article>
    );
}

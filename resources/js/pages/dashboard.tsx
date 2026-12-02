import { useLocalizedRoutes } from '@/hooks/use-localized-routes';
import { useLocale } from '@/hooks/use-locale';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowUpRight, Compass, ShieldCheck, UserRound } from 'lucide-react';
import { GameGrid } from '@/components/games/game-grid';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader } from '@/components/ui/card';
import type { PublicGame } from '@/types/game';

export default function Dashboard({ games }: { games: PublicGame[] }) {
    const { t } = useLocale();
    const routes = useLocalizedRoutes();
    const accountLinks = [
        {
            icon: UserRound,
            title: t('account.dashboard.my-profile'),
            description: t('account.dashboard.your-personal-information'),
            href: routes['profile.edit'](),
        },
        {
            icon: ShieldCheck,
            title: t('account.dashboard.security'),
            description: t('account.dashboard.protect-your-account'),
            href: routes['security.edit'](),
        },
    ];

    const { auth } = usePage().props;
    const firstName =
        auth.user?.name.trim().split(/\s+/)[0] || t('account.collector');

    return (
        <>
            <Head title={t('account.dashboard.my-space')} />
            <div className="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-8 px-4 py-7 sm:px-8 sm:py-9">
                <div className="flex flex-wrap items-end justify-between gap-5">
                    <div className="min-w-0">
                        <p className="mb-2 text-sm [overflow-wrap:anywhere] text-muted-foreground">
                            {t('account.greeting', { name: firstName })}
                        </p>
                        <h1 className="font-display text-4xl leading-none font-black uppercase sm:text-5xl">
                            {t('account.dashboard.my-space')}
                            <span className="text-brand-highlight">.</span>
                        </h1>
                    </div>
                    <Button
                        asChild
                        variant="outline"
                        className="h-11 rounded-xl bg-card"
                    >
                        <a href="#jeux">
                            <Compass className="size-4" aria-hidden="true" />
                            {t('account.dashboard.explore-games')}
                        </a>
                    </Button>
                </div>

                <p className="max-w-2xl text-sm leading-7 text-muted-foreground">
                    {t('account.dashboard.welcome-description')}
                </p>
                <div className="grid min-w-0 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_19rem]">
                    <section
                        id="jeux"
                        aria-labelledby="games-title"
                        className="scroll-mt-6 pb-3"
                    >
                        <div className="mb-5 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p className="mb-2 text-[0.65rem] font-semibold tracking-[0.18em] text-brand-highlight uppercase">
                                    {t('account.dashboard.games-eyebrow')}
                                </p>
                                <h2
                                    id="games-title"
                                    className="font-display text-3xl font-extrabold uppercase"
                                >
                                    {t('account.dashboard.games-to-explore')}
                                </h2>
                            </div>
                            <p className="text-sm text-muted-foreground">
                                {t('account.dashboard.games-description')}
                            </p>
                        </div>
                        <GameGrid
                            games={games}
                            className="lg:grid-cols-2 2xl:grid-cols-3"
                        />
                    </section>
                    <aside aria-labelledby="account-title" className="min-w-0">
                        <Card className="gap-3 rounded-2xl shadow-none">
                            <CardHeader>
                                <h2
                                    id="account-title"
                                    className="font-display text-2xl font-extrabold uppercase"
                                >
                                    {t('account.dashboard.made-for-you')}
                                </h2>
                                <p className="text-xs leading-5 text-muted-foreground">
                                    {t(
                                        'account.dashboard.your-account-essentials',
                                    )}
                                </p>
                            </CardHeader>
                            <CardContent className="px-3">
                                <ul className="space-y-1">
                                    {accountLinks.map(
                                        ({
                                            icon: Icon,
                                            title,
                                            description,
                                            href,
                                        }) => (
                                            <li key={title}>
                                                <Link
                                                    href={href}
                                                    className="group flex items-center gap-3 rounded-xl px-3 py-3.5 transition-colors hover:bg-accent/60 focus-visible:outline-2 focus-visible:outline-ring"
                                                >
                                                    <span className="flex size-9 shrink-0 items-center justify-center rounded-xl bg-secondary/60 text-muted-foreground group-hover:text-brand-highlight">
                                                        <Icon
                                                            className="size-4"
                                                            aria-hidden="true"
                                                        />
                                                    </span>
                                                    <span className="min-w-0 flex-1">
                                                        <span className="block text-sm font-medium">
                                                            {title}
                                                        </span>
                                                        <span className="mt-1 block text-xs leading-5 text-muted-foreground">
                                                            {description}
                                                        </span>
                                                    </span>
                                                    <ArrowUpRight
                                                        className="size-3.5 shrink-0 text-muted-foreground"
                                                        aria-hidden="true"
                                                    />
                                                </Link>
                                            </li>
                                        ),
                                    )}
                                </ul>
                            </CardContent>
                        </Card>
                        <section
                            aria-labelledby="collection-title"
                            className="mt-5 border-t border-border px-5 pt-5"
                        >
                            <h2
                                id="collection-title"
                                className="text-sm font-semibold"
                            >
                                {t('account.dashboard.my-collection')} ·{' '}
                                {t('account.dashboard.coming-soon')}
                            </h2>
                            <p className="mt-2 text-sm leading-6 text-muted-foreground">
                                {t('account.dashboard.collection-description')}
                            </p>
                        </section>
                        <p className="px-5 pt-5 text-xs leading-6 text-muted-foreground">
                            {t('account.dashboard.games-tagline')}
                            <br />
                            <span className="text-foreground">
                                {t('account.dashboard.games-subtitle')}
                            </span>
                        </p>
                    </aside>
                </div>

                <footer className="border-t border-border pt-5 text-xs text-muted-foreground">
                    GameStackr TCG <span aria-hidden="true">/</span>
                    {t('account.dashboard.footer-tagline')}
                </footer>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [{ title: 'account.dashboard.my-space', route: 'dashboard' }],
};

const pendingNavigations = new Set<() => void>();

export function registerPendingNavigation(cancel: () => void) {
    pendingNavigations.add(cancel);
    return () => {
        pendingNavigations.delete(cancel);
    };
}

type LocaleSwitch = {
    alternates: Readonly<Partial<Record<string, string>>>;
    locale: string;
    route: string | null;
    endpoint: string;
    hash: string;
};

type LocalePost = (
    url: string,
    data: { locale: string; route: string; target: string },
    options: {
        preserveScroll: boolean;
        preserveState: true;
        headers: { 'X-Locale-Switch': 'true' };
    },
) => void;

export function switchLocale(
    { alternates, locale, route, endpoint, hash }: LocaleSwitch,
    post: LocalePost,
) {
    const target = alternates[locale];
    if (!route || !target || !target.startsWith('/') || target.startsWith('//'))
        return;

    const fragment = hash.startsWith('#') ? hash : '';
    const assembly =
        route === 'games.cards.show'
            ? new URLSearchParams(target.split('?')[1]).get('assembly')
            : null;
    const followsAssembly =
        assembly !== null && fragment === `#assembly-${assembly}`;

    for (const cancel of pendingNavigations) cancel();
    post(
        endpoint,
        { locale, route, target: target + fragment },
        {
            preserveScroll: !followsAssembly,
            preserveState: true,
            headers: { 'X-Locale-Switch': 'true' },
        },
    );
}

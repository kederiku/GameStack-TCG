function internalUrl(value: string) {
    for (let index = 0; index < value.length; index++) {
        if (value.charCodeAt(index) < 32) return null;
    }
    if (
        !value.startsWith('/') ||
        value.startsWith('//') ||
        /[\\\s]/.test(value) ||
        value.length > 3000
    )
        return null;
    try {
        return new URL(value, 'https://catalog.invalid');
    } catch {
        return null;
    }
}

export function withReturnTo(destination: string, returnTo?: string): string {
    const url = internalUrl(destination);
    if (!url || !returnTo || !internalUrl(returnTo)) return destination;
    url.searchParams.set('returnTo', returnTo);
    url.searchParams.sort();
    return url.pathname + url.search + url.hash;
}

export function getReturnTo(
    currentUrl: string,
    parents: string[],
    fallback: string,
): string {
    const value = internalUrl(currentUrl)?.searchParams.get('returnTo');
    const url = value ? internalUrl(value) : null;
    return url &&
        parents.some((parent) => internalUrl(parent)?.pathname === url.pathname)
        ? value!
        : fallback;
}

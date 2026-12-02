import type { PropsWithChildren } from 'react';
import { Head, usePage } from '@inertiajs/react';
import { Toaster } from '@/components/ui/sonner';
import { LocaleProvider } from '@/i18n/provider';

export default function LocalizedApp({ children }: PropsWithChildren) {
    const { metadata } = usePage().props;

    return (
        <LocaleProvider>
            <Head>
                {metadata.canonical && (
                    <link
                        head-key="canonical"
                        rel="canonical"
                        href={metadata.canonical}
                    />
                )}
                {Object.entries(metadata.alternates).map(([language, url]) => (
                    <link
                        key={language}
                        head-key={`alternate-${language}`}
                        rel="alternate"
                        hrefLang={language}
                        href={url}
                    />
                ))}
                {metadata.robots && (
                    <meta
                        head-key="robots"
                        name="robots"
                        content={metadata.robots}
                    />
                )}
            </Head>
            {children}
            <Toaster />
        </LocaleProvider>
    );
}

import { createContext, useContext } from 'react';
import type { PropsWithChildren, ReactNode } from 'react';
import InputError from '@/components/input-error';
import { cn } from '@/lib/utils';

const FieldContext = createContext<{
    id: string;
    'aria-invalid': boolean;
    'aria-describedby': string | undefined;
} | null>(null);

export function useFieldControl() {
    return useContext(FieldContext) ?? {};
}

export function FormField({
    id,
    error,
    hint,
    className,
    children,
}: PropsWithChildren<{
    id: string;
    error?: string;
    hint?: ReactNode;
    className?: string;
}>) {
    const description = [hint && `${id}-hint`, error && `${id}-error`]
        .filter(Boolean)
        .join(' ');
    return (
        <FieldContext
            value={{
                id,
                'aria-invalid': Boolean(error),
                'aria-describedby': description || undefined,
            }}
        >
            <div className={cn('grid gap-2', className)}>
                {children}
                {hint && (
                    <div
                        id={`${id}-hint`}
                        className="text-sm leading-6 text-muted-foreground"
                    >
                        {hint}
                    </div>
                )}
                <InputError id={`${id}-error`} role="alert" message={error} />
            </div>
        </FieldContext>
    );
}

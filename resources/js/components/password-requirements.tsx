import { useLocale } from '@/hooks/use-locale';
import { passwordRequirements } from '@/lib/password-requirements';

export function PasswordRequirements({ rules }: { rules?: string }) {
    const { t } = useLocale();
    const { minLength, required } = passwordRequirements(rules);
    if (minLength === null) return null;
    return (
        <ul className="list-inside list-disc">
            <li>
                {t('auth.password-requirements.minimum', { count: minLength })}
            </li>
            {required.map((kind) => (
                <li key={kind}>{t(`auth.password-requirements.${kind}`)}</li>
            ))}
        </ul>
    );
}

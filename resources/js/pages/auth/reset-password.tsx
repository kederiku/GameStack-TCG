import { PasswordRequirements } from '@/components/password-requirements';
import { useLocale } from '@/hooks/use-locale';
import { useLocalizedRoutes } from '@/hooks/use-localized-routes';
import { Form, Head } from '@inertiajs/react';
import { FormField } from '@/components/form-field';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

type Props = {
    token: string;
    email: string;
    passwordRules: string;
};

export default function ResetPassword({ token, email, passwordRules }: Props) {
    const { t } = useLocale();
    const localized = useLocalizedRoutes();
    const update = localized['password.update'];

    return (
        <>
            <Head title={t('auth.reset-password.new-password')} />

            <Form
                {...update.form()}
                transform={(data) => ({ ...data, token, email })}
                resetOnSuccess={['password', 'password_confirmation']}
            >
                {({ processing, errors }) => (
                    <div className="grid gap-6">
                        <FormField id="email" error={errors.email}>
                            <Label htmlFor="email">
                                {t('auth.reset-password.email-address')}
                            </Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                autoComplete="email"
                                value={email}
                                className="mt-1 block w-full"
                                readOnly
                            />
                        </FormField>

                        <FormField
                            id="password"
                            error={errors.password}
                            hint={
                                <PasswordRequirements rules={passwordRules} />
                            }
                        >
                            <Label htmlFor="password">
                                {t('auth.reset-password.new-password')}
                            </Label>
                            <PasswordInput
                                showLabel={t(
                                    'auth.reset-password.show-password',
                                )}
                                hideLabel={t(
                                    'auth.reset-password.hide-password',
                                )}
                                id="password"
                                name="password"
                                autoComplete="new-password"
                                className="mt-1 block w-full"
                                autoFocus
                                placeholder={t(
                                    'auth.reset-password.your-password',
                                )}
                                passwordrules={passwordRules}
                            />
                        </FormField>

                        <FormField
                            id="password_confirmation"
                            error={errors.password_confirmation}
                        >
                            <Label htmlFor="password_confirmation">
                                {t('auth.reset-password.confirm-password')}
                            </Label>
                            <PasswordInput
                                showLabel={t(
                                    'auth.reset-password.show-password',
                                )}
                                hideLabel={t(
                                    'auth.reset-password.hide-password',
                                )}
                                id="password_confirmation"
                                name="password_confirmation"
                                autoComplete="new-password"
                                className="mt-1 block w-full"
                                placeholder={t(
                                    'auth.reset-password.confirm-password',
                                )}
                                passwordrules={passwordRules}
                            />
                        </FormField>

                        <Button
                            type="submit"
                            className="mt-4 w-full"
                            disabled={processing}
                            data-test="reset-password-button"
                        >
                            {processing && <Spinner />}
                            {t('auth.reset-password.save-password')}
                        </Button>
                    </div>
                )}
            </Form>
        </>
    );
}

ResetPassword.layout = {
    titleKey: 'auth.reset-password.a-new-password',
    descriptionKey: 'auth.reset-password.description',
};

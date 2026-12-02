import { PasswordRequirements } from '@/components/password-requirements';
import { useLocale } from '@/hooks/use-locale';
import { useLocalizedRoutes } from '@/hooks/use-localized-routes';
import { Form, Head } from '@inertiajs/react';
import { FormField } from '@/components/form-field';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

type Props = {
    passwordRules: string;
};

export default function Register({ passwordRules }: Props) {
    const { t } = useLocale();
    const localized = useLocalizedRoutes();
    const login = localized['login'];
    const store = localized['register.store'];

    return (
        <>
            <Head title={t('auth.register.create-an-account')} />
            <Form
                {...store.form()}
                resetOnSuccess={['password', 'password_confirmation']}
                disableWhileProcessing
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-6">
                            <FormField id="name" error={errors.name}>
                                <Label htmlFor="name">
                                    {t('auth.register.name')}
                                </Label>
                                <Input
                                    id="name"
                                    type="text"
                                    required
                                    autoFocus
                                    autoComplete="name"
                                    name="name"
                                    placeholder={t('auth.register.your-name')}
                                />
                            </FormField>

                            <FormField id="email" error={errors.email}>
                                <Label htmlFor="email">
                                    {t('auth.register.email-address')}
                                </Label>
                                <Input
                                    id="email"
                                    type="email"
                                    required
                                    autoComplete="email"
                                    name="email"
                                    placeholder={t(
                                        'auth.register.youexamplecom',
                                    )}
                                />
                            </FormField>

                            <FormField
                                id="password"
                                error={errors.password}
                                hint={
                                    <PasswordRequirements
                                        rules={passwordRules}
                                    />
                                }
                            >
                                <Label htmlFor="password">
                                    {t('auth.register.password')}
                                </Label>
                                <PasswordInput
                                    showLabel={t('auth.register.show-password')}
                                    hideLabel={t('auth.register.hide-password')}
                                    id="password"
                                    required
                                    autoComplete="new-password"
                                    name="password"
                                    placeholder={t(
                                        'auth.register.your-password',
                                    )}
                                    passwordrules={passwordRules}
                                />
                            </FormField>

                            <FormField
                                id="password_confirmation"
                                error={errors.password_confirmation}
                            >
                                <Label htmlFor="password_confirmation">
                                    {t('auth.register.confirm-password')}
                                </Label>
                                <PasswordInput
                                    showLabel={t('auth.register.show-password')}
                                    hideLabel={t('auth.register.hide-password')}
                                    id="password_confirmation"
                                    required
                                    autoComplete="new-password"
                                    name="password_confirmation"
                                    placeholder={t(
                                        'auth.register.confirm-password',
                                    )}
                                    passwordrules={passwordRules}
                                />
                            </FormField>

                            <Button
                                type="submit"
                                className="mt-2 w-full"
                                data-test="register-user-button"
                            >
                                {processing && <Spinner />}
                                {t('auth.register.create-my-account')}
                            </Button>
                        </div>

                        <div className="text-center text-sm text-muted-foreground">
                            {t('auth.register.already-have-an-account')}{' '}
                            <TextLink href={login()}>
                                {t('auth.register.log-in')}
                            </TextLink>
                        </div>
                    </>
                )}
            </Form>
        </>
    );
}

Register.layout = {
    titleKey: 'auth.register.create-your-account',
    descriptionKey: 'auth.register.description',
};

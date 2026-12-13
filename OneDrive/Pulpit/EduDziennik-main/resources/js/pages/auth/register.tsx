import { Head, useForm } from '@inertiajs/react';
import { useMemo } from 'react';
import { ErrorSummary } from '@/components/forms/error-summary';
import { FormField } from '@/components/forms/form-field';
import { SubmitButton } from '@/components/forms/submit-button';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Input } from '@/components/ui/input';
import { login } from '@/routes';
import { store } from '@/routes/register';

const noErrors: Record<string, string> = {};

const fields = {
    first_name: { id: 'first_name', label: 'Imię' },
    last_name: { id: 'last_name', label: 'Nazwisko' },
    email: { id: 'email', label: 'Adres e-mail' },
    password: { id: 'password', label: 'Hasło' },
    password_confirmation: {
        id: 'password_confirmation',
        label: 'Powtórz hasło',
    },
};

export type RegisterProps = {
    errors?: Record<string, string>;
};

export default function Register({ errors = noErrors }: RegisterProps) {
    // No remember key: passwords must not be persisted in history state.
    const form = useForm({
        first_name: '',
        last_name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });
    const feedback = useMemo(
        () => ({ ...errors, ...form.errors }),
        [errors, form.errors],
    );

    return (
        <>
            <Head title="Rejestracja" />
            <form
                noValidate
                aria-busy={form.processing}
                className="flex flex-1 flex-col gap-5 md:flex-none"
                onSubmit={(event) => {
                    event.preventDefault();
                    if (form.processing || !navigator.onLine) return;
                    form.post(store.url(), {
                        onFinish: () =>
                            form.reset('password', 'password_confirmation'),
                    });
                }}
            >
                <header className="space-y-1.5">
                    <h1 className="text-[32px] leading-10 font-semibold md:text-2xl md:leading-8">
                        Załóż konto
                    </h1>
                    <p className="text-base leading-6 text-form-muted md:text-sm md:leading-5">
                        Nowe konto otrzymuje rolę ucznia. Klasę przypisuje
                        administrator szkoły.
                    </p>
                </header>
                <ErrorSummary
                    errors={feedback}
                    fields={fields}
                    title="Nie udało się założyć konta"
                />
                <div className="grid gap-5 md:grid-cols-2 md:gap-4">
                    <FormField
                        {...fields.first_name}
                        error={feedback.first_name}
                    >
                        {(attributes) => (
                            <Input
                                {...attributes}
                                name="first_name"
                                autoComplete="given-name"
                                autoFocus
                                required
                                maxLength={80}
                                value={form.data.first_name}
                                disabled={form.processing}
                                onChange={(event) =>
                                    form.setData(
                                        'first_name',
                                        event.target.value,
                                    )
                                }
                            />
                        )}
                    </FormField>
                    <FormField {...fields.last_name} error={feedback.last_name}>
                        {(attributes) => (
                            <Input
                                {...attributes}
                                name="last_name"
                                autoComplete="family-name"
                                required
                                maxLength={80}
                                value={form.data.last_name}
                                disabled={form.processing}
                                onChange={(event) =>
                                    form.setData(
                                        'last_name',
                                        event.target.value,
                                    )
                                }
                            />
                        )}
                    </FormField>
                </div>
                <FormField {...fields.email} error={feedback.email}>
                    {(attributes) => (
                        <Input
                            {...attributes}
                            name="email"
                            type="email"
                            autoComplete="email"
                            autoCapitalize="none"
                            spellCheck={false}
                            required
                            maxLength={254}
                            value={form.data.email}
                            disabled={form.processing}
                            onChange={(event) =>
                                form.setData('email', event.target.value)
                            }
                        />
                    )}
                </FormField>
                <FormField
                    {...fields.password}
                    hint="Od 12 do 128 znaków."
                    error={feedback.password}
                >
                    {(attributes) => (
                        <PasswordInput
                            {...attributes}
                            name="password"
                            autoComplete="new-password"
                            required
                            maxLength={128}
                            value={form.data.password}
                            disabled={form.processing}
                            onChange={(event) =>
                                form.setData('password', event.target.value)
                            }
                        />
                    )}
                </FormField>
                <FormField
                    {...fields.password_confirmation}
                    error={feedback.password_confirmation}
                >
                    {(attributes) => (
                        <PasswordInput
                            {...attributes}
                            name="password_confirmation"
                            autoComplete="new-password"
                            required
                            maxLength={128}
                            value={form.data.password_confirmation}
                            disabled={form.processing}
                            onChange={(event) =>
                                form.setData(
                                    'password_confirmation',
                                    event.target.value,
                                )
                            }
                        />
                    )}
                </FormField>
                <div className="flex-1 md:hidden" />
                <SubmitButton
                    processing={form.processing}
                    className="login-submit w-full md:h-11"
                    data-test="register-button"
                >
                    {form.processing ? 'Zakładanie konta…' : 'Załóż konto'}
                </SubmitButton>
                <p className="text-center text-[13px] leading-[18px] text-form-muted md:text-left">
                    Masz już konto?{' '}
                    <TextLink href={login.url()}>Zaloguj się</TextLink>.
                </p>
            </form>
        </>
    );
}

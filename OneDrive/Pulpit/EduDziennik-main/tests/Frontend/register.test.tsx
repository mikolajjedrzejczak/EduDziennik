import { router } from '@inertiajs/react';
import type * as InertiaReact from '@inertiajs/react';
import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { describe, expect, it, vi } from 'vitest';
import Register from '@/pages/auth/register';

vi.mock('@inertiajs/react', async (importOriginal) => ({
    ...(await importOriginal<typeof InertiaReact>()),
    Head: () => null,
}));

describe('registration form', () => {
    it('submits only account fields (no role) and clears both passwords when the request finishes', async () => {
        const user = userEvent.setup();
        const post = vi
            .spyOn(router, 'post')
            .mockImplementation((_url, _data, options) => {
                options?.onFinish?.(
                    {} as Parameters<NonNullable<typeof options.onFinish>>[0],
                );
            });
        render(<Register />);
        await user.type(screen.getByLabelText('Imię'), 'Anna');
        await user.type(screen.getByLabelText('Nazwisko'), 'Nowak');
        await user.type(
            screen.getByLabelText('Adres e-mail'),
            'anna@example.com',
        );
        await user.type(
            screen.getByLabelText('Hasło', { exact: true }),
            'bardzo-tajne-haslo',
        );
        await user.type(
            screen.getByLabelText('Powtórz hasło', { exact: true }),
            'bardzo-tajne-haslo',
        );
        await user.click(screen.getByRole('button', { name: 'Załóż konto' }));
        expect(post).toHaveBeenCalledWith(
            '/register',
            {
                first_name: 'Anna',
                last_name: 'Nowak',
                email: 'anna@example.com',
                password: 'bardzo-tajne-haslo',
                password_confirmation: 'bardzo-tajne-haslo',
            },
            expect.any(Object),
        );
        expect(screen.getByLabelText('Hasło', { exact: true })).toHaveValue('');
        expect(
            screen.getByLabelText('Powtórz hasło', { exact: true }),
        ).toHaveValue('');
        expect(
            screen.getByRole('link', { name: 'Zaloguj się' }),
        ).toHaveAttribute('href', '/login');
        post.mockRestore();
    });

    it('shows server validation in a focused summary linked to the fields', () => {
        render(
            <Register
                errors={{
                    first_name: 'Wpisz imię.',
                    email: 'Ten adres e-mail jest już zajęty.',
                }}
            />,
        );
        expect(screen.getByRole('alert')).toHaveFocus();
        expect(
            screen.getByRole('link', { name: 'Imię: Wpisz imię.' }),
        ).toBeInTheDocument();
        expect(
            screen.getByLabelText('Adres e-mail'),
        ).toHaveAccessibleDescription(
            expect.stringContaining('Ten adres e-mail jest już zajęty.'),
        );
    });
});

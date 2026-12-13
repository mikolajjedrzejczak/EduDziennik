<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\NormalizesAccountInput;
use App\Http\Requests\MutationRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

/** Public self-registration (ADR-012): only name, e-mail and password; role and status are never client input. */
class RegisterRequest extends MutationRequest
{
    use NormalizesAccountInput;

    public function authorize(): bool
    {
        return true; // The guest middleware owns access to this public form.
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'first_name' => self::NAME_RULES,
            'last_name' => self::NAME_RULES,
            // Rule::unique does not filter soft-deleted rows: a deleted account keeps its address reserved.
            'email' => ['bail', 'required', 'string', 'email', 'max:254', Rule::unique(User::class, 'email')],
            'password' => ['bail', 'required', 'string', 'min:12', 'max:128', 'confirmed'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['first_name' => 'imię', 'last_name' => 'nazwisko', 'email' => 'adres e-mail', 'password' => 'hasło'];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'first_name.required' => 'Wpisz imię.',
            'last_name.required' => 'Wpisz nazwisko.',
            'email.required' => 'Wpisz adres e-mail.',
            'email.email' => 'Wpisz poprawny adres e-mail.',
            'password.required' => 'Wpisz hasło.',
            'first_name.regex' => 'Imię może zawierać litery, spacje, apostrof i łącznik.',
            'last_name.regex' => 'Nazwisko może zawierać litery, spacje, apostrof i łącznik.',
            'email.unique' => 'Ten adres e-mail jest już zajęty.',
            'password.min' => 'Hasło musi mieć od 12 do 128 znaków.',
            'password.max' => 'Hasło musi mieć od 12 do 128 znaków.',
            'password.confirmed' => 'Potwierdzenie hasła nie zgadza się.',
        ];
    }
}

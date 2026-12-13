<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

/**
 * ADR-012: a self-registered account is always an active student without a class.
 * Only an administrator can enrol it, or change its role (teacher/admin).
 */
class RegistrationService
{
    /** @param  array{first_name: string, last_name: string, email: string, password: string}  $account */
    public function register(array $account): User
    {
        try {
            // The "hashed" cast on User stores the password as a bcrypt hash.
            return User::create([...$account, 'role' => 'student', 'status' => 'active']);
        } catch (UniqueConstraintViolationException) {
            // Lost a race against a concurrent create: same message as the request-level unique rule.
            throw ValidationException::withMessages(['email' => 'Ten adres e-mail jest już zajęty.']);
        }
    }
}

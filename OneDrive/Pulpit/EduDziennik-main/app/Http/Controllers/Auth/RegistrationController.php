<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class RegistrationController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('auth/register');
    }

    public function store(RegisterRequest $request, RegistrationService $registration): RedirectResponse
    {
        /** @var array{first_name: string, last_name: string, email: string, password: string} $account */
        $account = $request->safe()->only(['first_name', 'last_name', 'email', 'password']);
        $user = $registration->register($account);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');
        $request->session()->put('password_hash_web', Auth::guard('web')->hashPasswordForCookie($user->getAuthPassword()));
        $user->forceFill(['last_login_at' => now()])->save();

        return to_route('dashboard');
    }
}

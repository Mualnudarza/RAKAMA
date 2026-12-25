<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

final class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = $request->user();

            if ($user instanceof User && $user->is_active) {
                return redirect()->route('admin.dashboard');
            }

            $this->terminateSession($request);

            return view('admin.login')->withErrors([
                'email' => __('site.auth.inactive_account'),
            ]);
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:191'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $remember = $request->boolean('remember');

        if (! Auth::attempt(['email' => $email, 'password' => $credentials['password']], $remember)) {
            Log::notice('Admin login failed.', [
                'email_hash' => hash('sha256', $email),
            ]);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => __('site.auth.invalid_credentials')]);
        }

        $user = $request->user();

        if (! $user instanceof User || ! $user->is_active) {
            Log::warning('Inactive admin account attempted login.', [
                'user_id' => $user?->getKey(),
            ]);

            $this->terminateSession($request);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('site.auth.inactive_account')]);
        }

        $request->session()->regenerate();

        Log::info('Admin login succeeded.', [
            'user_id' => $user->getKey(),
            'role' => $user->role,
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->terminateSession($request);

        return redirect()->route('admin.login');
    }

    private function terminateSession(Request $request): void
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }
}

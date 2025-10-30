<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * Implements role-based redirection to specific dashboards.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        
        $user = Auth::user();

        // 1. Check if the user is an admin (assuming a method isAdmin() exists on the User model)
        if ($user && $user->isAdmin()) {
            // Admin logs in: Redirect to the Admin Package Index route (/packages)
            return redirect()->intended(route('admin.index'));
        }

        // 2. Normal User logs in: Redirect to the User Dashboard route (/dashboard)
        return redirect()->intended(route('user.dashboard'));

    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

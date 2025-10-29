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
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authentification gérée par LoginRequest
        $request->authenticate();

        $request->session()->regenerate();

        // Redirection selon le type d'utilisateur
        
        // Si c'est un personnel (guard 'web')
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            
            if ($user->role == 'employé') {
                return redirect()->route('dashboard');
            }
            
            return redirect()->intended(route('dashboard'));
        }

        // Si c'est un tuteur (guard 'guardian')
        if (Auth::guard('guardian')->check()) {
            return redirect()->route('utilisateur.appointment.create');
        }

        // Fallback (ne devrait jamais arriver)
        return redirect()->route('login');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Déconnecter le guard actif
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        } elseif (Auth::guard('guardian')->check()) {
            Auth::guard('guardian')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
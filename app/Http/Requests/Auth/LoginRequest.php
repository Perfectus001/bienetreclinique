<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Guardian;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     * Détecte automatiquement si c'est un personnel ou un tuteur.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('email', 'password');
        $remember = $this->boolean('remember');

        // 🔍 ÉTAPE 1: Vérifier si c'est un PERSONNEL (table users)
        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            // Vérifier si le compte est actif
            if (!$user->isActive) {
                RateLimiter::hit($this->throttleKey());
                
                throw ValidationException::withMessages([
                    'email' => 'Votre compte est inactif. Contactez l\'administration.',
                ]);
            }

            // Tenter la connexion avec le guard 'web'
            if (Auth::guard('web')->attempt($credentials, $remember)) {
                RateLimiter::clear($this->throttleKey());
                return; // Connexion réussie
            }

            // Mot de passe incorrect
            RateLimiter::hit($this->throttleKey());
            
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // 🔍 ÉTAPE 2: Vérifier si c'est un TUTEUR (table guardians)
        $guardian = Guardian::where('email', $credentials['email'])->first();

        if ($guardian) {
            // Vérifier si le guardian a un compte activé
            if (!$guardian->hasAccount()) {
                RateLimiter::hit($this->throttleKey());
                
                throw ValidationException::withMessages([
                    'email' => 'Vous n\'avez pas encore de compte. Veuillez contacter l\'administration pour activer votre accès.',
                ]);
            }

            // Vérifier si le compte est actif
            if (!$guardian->is_active) {
                RateLimiter::hit($this->throttleKey());
                
                throw ValidationException::withMessages([
                    'email' => 'Votre compte est inactif. Contactez l\'administration.',
                ]);
            }

            // Tenter la connexion avec le guard 'guardian'
            if (Auth::guard('guardian')->attempt($credentials, $remember)) {
                RateLimiter::clear($this->throttleKey());
                return; // Connexion réussie
            }

            // Mot de passe incorrect
            RateLimiter::hit($this->throttleKey());
            
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // 🔍 ÉTAPE 3: Aucun compte trouvé
        RateLimiter::hit($this->throttleKey());
        
        throw ValidationException::withMessages([
            'email' => 'Aucun compte trouvé avec cette adresse email.',
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
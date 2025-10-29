<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nif_ninu' => ['required', 'string', 'max:255', 'unique:guardians,identification_number'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:guardians,email'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ], [
            // Messages personnalisés
            'name.required' => 'Le nom complet est obligatoire.',
            'name.string' => 'Le nom complet doit être une chaîne de caractères.',
            'name.max' => 'Le nom complet ne peut pas dépasser 255 caractères.',

            'nif_ninu.required' => 'Le numéro d’identification est obligatoire.',
            'nif_ninu.string' => 'Le numéro d’identification doit être une chaîne de caractères.',
            'nif_ninu.max' => 'Le numéro d’identification ne peut pas dépasser 255 caractères.',
            'nif_ninu.unique' => 'Ce numéro d’identification est déjà enregistré.',

            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 12 caractères.',

            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.string' => 'L’adresse e-mail doit être une chaîne de caractères.',
            'email.lowercase' => 'L’adresse e-mail doit être en minuscules.',
            'email.email' => 'L’adresse e-mail doit être valide.',
            'email.max' => 'L’adresse e-mail ne peut pas dépasser 255 caractères.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',

            'address.string' => 'L’adresse doit être une chaîne de caractères.',
            'address.max' => 'L’adresse ne peut pas dépasser 255 caractères.',

            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $guard = Guardian::create([
            'full_name' => $request->name,
            'identification_number'=>$request->nif_ninu,
            'isActive'=>$request->isActive,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($guard));

       // Auth::login($user);
       
            return redirect(route('dashboard', absolute: false));
    }
}

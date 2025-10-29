<?php

namespace App\Http\Controllers\Personnel;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;

class GuardianControllerPersonnel extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $guardians = Guardian::withCount('children')->get();

        return view('back.guardian.index',[
            'guardians' => $guardians
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('back.guardian.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ.\-\s]+$/'],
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

        $request['name'] = collect(preg_split('/\s+/', trim($request['name'])))
        ->filter()
        ->map(function ($word) {
            return collect(explode('-', $word))
                ->map(fn($part) => ucfirst(strtolower($part)))
                ->implode('-');
        })
        ->implode(' ');

        $guard = Guardian::create([
            'full_name' => $request->name,
            'identification_number'=>$request->nif_ninu,
            'isActive'=>'1',
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
        ->route('personnel.guardian.index')
        ->with('success', 'Enregistrement fait avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Guardian $guardian)
    {
        //
        $guardians = Guardian::find($guardian->id);
        $nombreEnfants = $guardian->children()->count();

        return view('back.guardian.show',[
            'guardian' => $guardians,
            'nombreEnfants' => $nombreEnfants
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guardian $guardian)
    {
        //
        $guardians = Guardian::find($guardian->id);

        return view('back.guardian.show',[
            'guardian' => $guardians
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guardian $guardian)
    {
        //
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-zÀ-ÖØ-öø-ÿ.\-\s]+$/'],
            'nif_ninu' => ['required', 'string', 'max:255', 'unique:guardians,identification_number'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:guardians,email'],
            'address' => ['nullable', 'string', 'max:255'],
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
        ]);

        $request['name'] = collect(preg_split('/\s+/', trim($request['name'])))
        ->filter()
        ->map(function ($word) {
            return collect(explode('-', $word))
                ->map(fn($part) => ucfirst(strtolower($part)))
                ->implode('-');
        })
        ->implode(' ');

        $guardian->update([
            'full_name' => $request->name,
            'identification_number'=>$request->nif_ninu,
            'isActive'=>'1',
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return redirect()
        ->route('personnel.guardian.show')
        ->with('success', 'Mise à jour fait avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guardian $guardian)
    {
        //
    }

    public function activateGuardian(Guardian $guardian)
    {
        $guardian->update(['is_active' => 1,]);


        return redirect()
            ->route('personnel.guardian.index')
            ->with('success', 'Le compte du tuteur a été activé avec succès.');
    }

    public function disableGuardian(Guardian $guardian)
    {
        $guardian->update(['is_active' => 0,]);


        return redirect()
            ->route('personnel.guardian.index')
            ->with('success', 'Le compte du tuteur a été désactivé avec succès.');
    }
}

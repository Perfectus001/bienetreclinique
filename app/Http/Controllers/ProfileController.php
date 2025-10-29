<?php
// app/Http/Controllers/ProfileController.php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Guardian;

class ProfileController extends Controller
{
    /**
     * Récupérer l'utilisateur connecté
     */
    private function getUser()
    {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->user();
        }
        
        return Auth::guard('guardian')->user();
    }

    /**
     * Récupérer le type de guard actif
     */
    private function getGuardType()
    {
        return Auth::guard('web')->check() ? 'web' : 'guardian';
    }

    /**
     * Afficher le formulaire de profil
     */
    public function edit(Request $request): View
    {
        $user = $this->getUser();
        $guard = $this->getGuardType();

        return view('profile.edit', compact('user', 'guard'));
    }

    /**
     * Mettre à jour le profil
     */
    public function update(Request $request): RedirectResponse
    {
        $guard = $this->getGuardType();
        
        // Récupérer le modèle selon le guard
        if ($guard === 'guardian') {
            $user = Guardian::findOrFail(Auth::guard('guardian')->id());
        } else {
            $user = User::findOrFail(Auth::id());
        }

        // Validation selon le guard
        if ($guard === 'guardian') {
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|unique:guardians,email,' . $user->id,
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
        } else {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
        }

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($user->image && file_exists(public_path('back_auth/assets/profile/' . $user->image))) {
                unlink(public_path('back_auth/assets/profile/' . $user->image));
            }

            // Sauvegarder la nouvelle image
            $ext = $request->file('image')->extension();
            $file_name = date('YmdHis') . '.' . $ext;
            $request->file('image')->move(public_path('back_auth/assets/profile'), $file_name);
            
            $user->image = $file_name;
        }

        // Mettre à jour les données selon le guard
        if ($guard === 'guardian') {
            $user->full_name = $validated['full_name'];
            $user->email = $validated['email'];
        } else {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
        }

        // Vérifier si l'email a changé
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Sauvegarder
        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'Votre profil a été mis à jour avec succès');
    }

    /**
     * Supprimer le compte
     */
    public function destroy(Request $request): RedirectResponse
    {
        $guard = $this->getGuardType();

        // Validation du mot de passe
        $request->validate([
            'password' => ['required', 'current_password:' . $guard],
        ]);

        // Récupérer le modèle selon le guard
        if ($guard === 'guardian') {
            $user = Guardian::findOrFail(Auth::guard('guardian')->id());
        } else {
            $user = User::findOrFail(Auth::id());
        }

        // Déconnecter selon le guard
        Auth::guard($guard)->logout();

        // Supprimer l'image si elle existe
        if ($user->image && file_exists(public_path('back_auth/assets/profile/' . $user->image))) {
            unlink(public_path('back_auth/assets/profile/' . $user->image));
        }

        // Supprimer l'utilisateur
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
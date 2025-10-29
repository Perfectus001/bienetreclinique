<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Guardian;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */

    public function update(Request $request): RedirectResponse
    {
        $guard = Auth::guard('web')->check() ? 'web' : 'guardian';

        $validated = $request->validate([
            'current_password' => ['required', 'current_password:' . $guard],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // Récupérer le modèle
        if ($guard === 'guardian') {
            $user = Guardian::findOrFail(Auth::guard('guardian')->id());
        } else {
            $user = User::findOrFail(Auth::id());
        }

        // ✅ PAS DE Hash::make() ! Le modèle le fait automatiquement
        $user->password = $guard === 'guardian'? Hash::make($validated['password']): $validated['password'];
        $user->save();

        return back()->with('status', 'password-updated');
    }
}

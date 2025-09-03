<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Appointment;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $count_appointment = Appointment::count();
         $data = Appointment::where('isActive','0')
        ->where('email', Auth::User()->email)->get();
        $count_valide = Appointment::where('isActive', '1')->count();
        $count_valided = Appointment::where('isActive', '0')->count();
        
        if (Auth::user()->role == 'admin'){
            $appoint=Appointment::all();
        }
        else{
             $appoint=Appointment::where('email', Auth::User()->email)->get();
        }
        return view('profile.edit',[
            'user' => $request->user(),
            'count_appointment'=>$count_appointment,
            'count_valide'=>$count_valide,
            'count_valided'=>$count_valided,
            'data'=>$data,
            'appoint'=>$appoint
        ]);





    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        
        if ($request->hasFile('image')) {
            if (file_exists(public_path('back_auth/assets/profile'.$request->user()->image)) AND !empty($request->user()->image) ) {
                unlink(public_path('back_auth/assets/profile'.$request->user()->image));
            }
        }
        $ext = $request->file('image')->extension();
        $file_name = date('YmdHis').'.'.$ext;
        $request->file('image')->move(public_path('back_auth/assets/profile'), $file_name);

        $request->user()->image = $file_name;
        $request->user()->name = $request->name;
        $request->user()->email = $request->email;

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'Votre profile a été mise a jour');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

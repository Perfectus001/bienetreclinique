<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\AppointmentStatusChanged;



class HeaderController extends Controller
{
    /*public function appointment(){
             $count_isActive = Appointment::where('isActive', '1')->count();
           
            return view('back.partials.header', [
                'count_isActive'=>$count_isActive,
            ]);
    }*/

    public function index()
    {
        $user = Auth::guard('web')->check() ? Auth::user() : 
                (Auth::guard('guardian')->check()  ? Auth::guard('guardian')->user()  : null);

        // Use notifications() and filter unread by read_at in case the model doesn't expose unreadNotifications()
        $count_notifications = $user ? $user->notifications->whereNull('read_at')->count() : 0;

        // Récupérer les notifications si tu veux les afficher (latest 5 unread)

        return view('back.partials.header', compact('count_notifications'));
    }
}

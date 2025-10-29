<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Guardian;
use Illuminate\Support\Facades\Auth;



class NotificationController extends Controller
{
    //
    private function getUser()
    {
        return Auth::guard('web')->check() ? Auth::user() : Auth::guard('guardian')->user();
    }

    public function index()
    {
        $user = $this->getUser();
        $user->unreadNotifications->markAsRead();
        $notifications = $user->notifications->sortByDesc('created_at');
        return view('back.appointment.all_views', compact('notifications'));
    }

    // Marquer une notification comme lue
    public function markAsRead($id)
    {
        $user = $this->getUser();
        $notification = $user->notifications->findOrFail($id);
        $notification->markAsRead();

        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }

    // Marquer toutes les notifications comme lues
    public function markAllAsRead()
    {
        $user = $this->getUser();
        $user->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    // Supprimer une notification
    public function destroy($id)
    {
        $user = $this->getUser();
        $notification = $user->notifications->findOrFail($id);
        $notification->delete();

        return redirect()->back()->with('success', 'Notification supprimée.');
    }
}

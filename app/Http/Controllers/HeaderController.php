<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class HeaderController extends Controller
{public function appointment(){
             $count_isActive = Appointment::where('isActive', '1')->count();
           
            return view('back.partials.header', [
                'count_isActive'=>$count_isActive,
            ]);
    }
}

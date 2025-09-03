<?php

namespace App\Http\Controllers;
use App\Models\Appointment;
class DashboardController extends Controller
{
    public function index(){
       
        $count_appointment = Appointment::count();
        $data = Appointment::where('isActive','0')->get();
        $count_valide = Appointment::where('isActive', '1')->count();
        $count_valided = Appointment::where('isActive', '0')->count();
        return view('back.dashboard',
        [
            'count_appointment'=>$count_appointment,
            'count_valide'=>$count_valide,
            'count_valided'=>$count_valided,
            'data'=>$data
        ]
        );
    }

    



}

<?php

namespace App\Http\Controllers\Appointment;

use App\Models\Appointment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Http\Requests\Appointment\UpdateAppointmentRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::guard('web')->check() ? Auth::user() : Auth::guard('guardian')->user();
        $count_appointment = Appointment::where('email', $user->email)->get();
         $data = Appointment::where('isActive','0')
        ->where('email', $user->email)->get();
         $count_valide = Appointment::where('isActive','1')
        ->where('email', $user->email)->get();

       // $count_valide = Appointment::where('isActive', '1')->count();
        $count_valided = Appointment::where('isActive', '0')->count();
        
        if (Auth::guard('web')->check() ? Auth::user()->role=='admin' : false){
            $appoint=Appointment::all();
        }
        else{
            $user = Auth::guard('web')->check() ? Auth::user() : Auth::guard('guardian')->user();
            $appoint=Appointment::where('email', $user->email)->get();
        }
        return view('back.appointment.index',[
            'count_appointment'=>$count_appointment,
            'count_valide'=>$count_valide,
            'count_valided'=>$count_valided,
            'data'=>$data,
            'appoint'=>$appoint
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        /*$count_appointment = Appointment::count();
        $data = Appointment::where('email', Auth::User()->email)->get();
        $count_valide = Appointment::where('isActive', '1')->count();
        $count_valided = Appointment::where('isActive', '0')->count();
        return view('back.appointment.create',[
            'count_appointment'=>$count_appointment,
            'count_valide'=>$count_valide,
            'count_valided'=>$count_valided,
            'data'=>$data,
        ]);*/

        if (Auth::guard('guardian')->check()) {
            // C'est un TUTEUR
            $user = Auth::guard('guardian')->user();
            $isGuardian = true;
        } else {
            // C'est un PERSONNEL
            $user = Auth::user(); // ou Auth::guard('web')->user()
            $isGuardian = false;
        }

        // Statistiques selon le type
        if ($isGuardian) {
            // Tuteur : seulement SES rendez-vous
            $count_appointment = Appointment::where('email', $user->email)->count();
            $data = Appointment::where('email', $user->email)->get();
            $count_valide = Appointment::where('email', $user->email)->where('isActive', '1')->count();
            $count_valided = Appointment::where('email', $user->email)->where('isActive', '0')->count();
        } else {
            // Personnel : TOUS les rendez-vous
            $count_appointment = Appointment::count();
            $data = Appointment::all();
            $count_valide = Appointment::where('isActive', '1')->count();
            $count_valided = Appointment::where('isActive', '0')->count();
        }

        return view('back.appointment.create', [
            'count_appointment' => $count_appointment,
            'count_valide' => $count_valide,
            'count_valided' => $count_valided,
            'data' => $data,
            'user' => $user,
            'isGuardian' => $isGuardian, // ← Passer cette variable à la vue
        ]);
    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAppointmentRequest $request)
    {
        $request->validated($request->all());
        Appointment::create([
            'name' => $request->name,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'code_appointment'=>$request->code_appointment,
            'date_appointment'=>$request->date_appointment,
            'time_appointment'=>$request->time_appointment,
            'description'=>$request->description,
            'slug'=>$request->slug,
            'isActive'=>$request->isActive,
        ]);
        return to_route('appointment.index')->with('success',"Rendez-vous enregistré avec success, vous etes sur la liste d'attente. on vous revient sous peu. Merci d'avoir choisir PURE BIEN ETRE CLINIQUE");
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        $user = Auth::guard('web')->check() ? Auth::user() : Auth::guard('guardian')->user();
        $count_appointment = Appointment::count();
        $data = Appointment::where('isActive','0')
        ->where('email', $user->email)->get();
        $count_valide = Appointment::where('isActive', '1')->count();
        $count_valided = Appointment::where('isActive', '0')->count();
        return view('back.appointment.modify',[
                 'count_appointment'=>$count_appointment,
            'count_valide'=>$count_valide,
            'count_valided'=>$count_valided,
            'data'=>$data,
            'appointment'=>$appointment
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $request->validated($request->all());
        $appointment->update($request->all());
        return to_route('appointment.index')->with('success','rendez-vous modifié avec success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return to_route('appointment.index')->with('success','rendez-vous supprimé avec success');
    
    }

public function all_views(){
        $user = Auth::guard('web')->check() ? Auth::user() : Auth::guard('guardian')->user();
        $count_appointment = Appointment::where('email', $user->email)->get();
         $data = Appointment::where('isActive','1')
        ->where('email', $user->email)->get();
        $count_valide = Appointment::where('isActive','1')->count();
        $count_valided = Appointment::where('isActive','0')->count();

       // $count_valide = Appointment::where('isActive', '1')->count();
        $count_valided = Appointment::where('isActive', '0')->count();
    return view('back.appointment.all_views',[
          'count_appointment'=>$count_appointment,
            'count_valide'=>$count_valide,
            'count_valided'=>$count_valided,
            'data'=>$data,

    ]);
}
public function printerFile(){
        $user = Auth::guard('web')->check() ? Auth::user() : Auth::guard('guardian')->user();
        $data = Appointment::where('isActive','1')
        ->where('email', $user->email)->first();
        $data = [
            'id' => $data->id,
            'name' => $data->name,
            'email' => $data->email,
            'adresse' => $data->adresse,
            'telephone'=>$data->telephone,
            'isActive' => $data->isActive,
            'date_appointment' => $data->date_appointment,
            'time_appointment' => $data->time_appointment,
            'code_appointment' => $data->code_appointment,
        ];   
        $pdf = PDF::loadView('back.appointment.printerFile', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('DataPrinter.pdf');
}
  
}

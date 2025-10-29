<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Models\Child;
use App\Models\User;
use App\Notifications\NewAppointmentNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AppointmentControllerUtilisateur extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $userId = Auth::guard('guardian')->user()->id;

        $children = Child::with([
            'guardian',
            'appointments'
        ])
        ->where('guardian_id', $userId)
        ->whereHas('appointments')
        ->get();
        return view('back.appointment.utilisateur.index', [
            'children' => $children
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // C'est un TUTEUR
        $user = Auth::guard('guardian')->user();

        $children = Child::where('guardian_id', $user->id)->get();

        return view('back.appointment.utilisateur.create', [
            'user' => $user,
            'children' => $children
        ]);

        /*$count_appointment = Appointment::where('email', $user->email)->count();
        $data = Appointment::where('email', $user->email)->get();
        $count_valide = Appointment::where('email', $user->email)->where('isActive', '1')->count();
        $count_valided = Appointment::where('email', $user->email)->where('isActive', '0')->count();
        

        return view('back.appointment.utilisateur.create', [
            'count_appointment' => $count_appointment,
            'count_valide' => $count_valide,
            'count_valided' => $count_valided,
            'data' => $data,
            'user' => $user,
            'children' => $children
        ]);*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $user = Auth::guard('guardian')->user();
        
        $validatedData = $request->validate([
            'child_id' => 'required|exists:children,id',
            'code_appointment' => 'required|string|max:255',
            'date_appointment' => 'required|string',
            'time_appointment' => 'required',
            'description' => 'required|string',
            'slug' => 'nullable|string',
            'isActive' => 'boolean',
        ]);

        $existingAppointment = Appointment::where('child_id', $validatedData['child_id'])
            ->where('status', 'pending')
            ->first();

        if ($existingAppointment) {
            return redirect()
                ->route('utilisateur.appointment.show', $existingAppointment)
                ->with('error', "Cet enfant a déjà un rendez-vous en attente.");
        }

        $appointment = Appointment::create([
            'child_id' => $validatedData['child_id'],
            'code_appointment' => $validatedData['code_appointment'],
            'date_appointment' => $validatedData['date_appointment'],
            'appointment_time' => date('H:i:s', strtotime($validatedData['time_appointment'])),
            'description' => $validatedData['description'] ?? '',
            'slug' => $validatedData['slug'] ?? '',
            'isActive' => 0,
        ]);

        $appointment->load('child.guardian');

        $admin = User::where('role', 'admin')->first();
        $admin?->notify(new NewAppointmentNotification($appointment));

        return redirect()
        ->route('utilisateur.appointment.index')
        ->with('success', "Rendez-vous enregistré avec success, vous etes sur la liste d'attente. on vous revient sous peu. Merci d'avoir choisir PURE BIEN ETRE CLINIQUE");
        //return to_route('back.appointment.utilisateur.index')->with('success',"Rendez-vous enregistré avec success, vous etes sur la liste d'attente. on vous revient sous peu. Merci d'avoir choisir PURE BIEN ETRE CLINIQUE");
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
        $child = Child::with('guardian')->find($appointment->child_id);

        return view('back.appointment.utilisateur.show',
            ['appointment' => $appointment,
            'child' => $child
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //
        $child = Child::with('guardian')->find($appointment->child_id);

        if ($appointment->status != 'pending') {
            return redirect()
                ->route('utilisateur.appointment.show', $appointment)
                ->with('error', "Seul un rendez-vous en attente peut etre modifier. \n Merci de contacter le support si vous souhaitez faire des modifications.");
        }

        return view('back.appointment.utilisateur.update',
            ['appointment' => $appointment,
            'child' => $child
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
        $user = Auth::guard('guardian')->user();
        
        $validatedData = $request->validate([
            'child_id' => 'required|exists:children,id',
            'code_appointment' => 'required|string|max:255',
            'date_appointment' => 'required|string',
            'time_appointment' => 'required',
            'description' => 'required|string',
            'slug' => 'nullable|string',
            'isActive' => 'boolean',
        ]);

        $appointment->update([
            'child_id' => $validatedData['child_id'],
            'code_appointment' => $validatedData['code_appointment'],
            'date_appointment' => $validatedData['date_appointment'],
            'appointment_time' => date('H:i:s', strtotime($validatedData['time_appointment'])),
            'description' => $validatedData['description'] ?? '',
            'slug' => $validatedData['slug'] ?? '',
            'isActive' => 0,
        ]);
         return redirect()
        ->route('utilisateur.appointment.index')
        ->with('success', "Rendez-vous mise à jour avec succès !");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        //
    }

    public function printerFile(Appointment $appointment){
    
        $child = Child::with('guardian')->find($appointment->child_id);

        // Générer le PDF directement
        $data = compact('child', 'appointment');
        $pdf = Pdf::loadView('back.appointment.utilisateur.printerFile', $data);
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('Consultation_' . $child->first_name . '_' . $child->last_name . '_' . date('d-m-Y') . '.pdf');
    }
}

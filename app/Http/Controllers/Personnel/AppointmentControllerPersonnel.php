<?php

namespace App\Http\Controllers\Personnel;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Child;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\AppointmentStatusChanged;
use App\Models\User;
use App\Http\Requests\Appointment\StoreAppointmentRequest;
use App\Http\Requests\Appointment\UpdateAppointmentRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class AppointmentControllerPersonnel extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        /*$user = Auth::guard('web')->check() ? Auth::user() : Auth::guard('guardian')->user();
        $count_appointment = Appointment::all();
         $data = Appointment::where('isActive','0');
         $count_valide = Appointment::where('isActive','1');

       // $count_valide = Appointment::where('isActive', '1')->count();
        $count_valided = Appointment::where('isActive', '0')->count();
        
        $appoint=Appointment::all();*/

        $children = Child::with([
            'guardian',
            'appointments'
        ])->whereHas('appointments')->get();

        return view('back.appointment.personnel.index', [
            'children' => $children
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $user = Auth::guard('web')->user();

        $guardians = Guardian::all();

        return view('back.appointment.personnel.create', [
            'user' => $user,
            'guardians' => $guardians
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'email' => 'required|email',
            'guardian_id' => 'required|exists:guardians,id',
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
            'isActive' => 1,
        ]);

        return redirect()
        ->route('personnel.appointment.index')
        ->with('success', "Rendez-vous enregistré avec succès !");
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
        $child = Child::with('guardian')->find($appointment->child_id);

        return view('back.appointment.personnel.show',[
            'appointment' => $appointment,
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
        $guardians = Guardian::all();

        if ($appointment->status != 'pending') {
            return redirect()
                ->route('personnel.appointment.show', $appointment)
                ->with('error', "Seul un rendez-vous en attente peut etre modifier.");
        }

        return view('back.appointment.personnel.update',
            ['appointment' => $appointment,
            'child' => $child,
            'guardians' => $guardians
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
        $validatedData = $request->validate([
            'email' => 'required|email',
            'guardian_id' => 'required|exists:guardians,id',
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
            'isActive' => 1,
        ]);
         return redirect()
        ->route('personnel.appointment.index')
        ->with('success', "Rendez-vous mise à jour avec succès !");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        //
    }

    public function validateAppointment(Appointment $appointment)
    {
        $appointment->update(['isActive' => 1, 'status' => 'done',]);
        
        $guardian = $appointment->child->guardian ?? null;

        if ($guardian) {
            $guardian->notify(new AppointmentStatusChanged($appointment, 'done'));
        }


        return redirect()
            ->route('personnel.appointment.index')
            ->with('success', 'Le rendez-vous a été approuvé avec succès.');
    }

    public function unvalidateAppointment(Appointment $appointment)
    {
        $appointment->update(['isActive' => 0, 'status' => 'canceled',]);

        $guardian = $appointment->child->guardian ?? null;

        if ($guardian) {
            $guardian->notify(new AppointmentStatusChanged($appointment, 'canceled'));
        }

        return redirect()
            ->route('personnel.appointment.index')
            ->with('success', 'Le rendez-vous a été annulé avec succès.');
    }

    public function getChildren(Guardian $guardian)
    {
        $children = $guardian->children()
                            ->select('id', 'first_name', 'last_name', 'date_of_birth')
                            ->get();

        return response()->json([
            'success' => true,
            'children' => $children,
            'guardian' => [
                'id' => $guardian->id,
                'email' => $guardian->email,
            ],
            
        ]);
    }
}

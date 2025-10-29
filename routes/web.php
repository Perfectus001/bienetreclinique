<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Appointment\AppointmentController;
use App\Http\Controllers\Consultation\ConsultationController;

use App\Http\Controllers\Utilisateur\ChildrenControllerUtilisateur;
use App\Http\Controllers\Utilisateur\AppointmentControllerUtilisateur;
use App\Http\Controllers\Utilisateur\ConsultationControllerUtilisateur;

use App\Http\Controllers\Personnel\ChildrenControllerPersonnel;
use App\Http\Controllers\Personnel\AppointmentControllerPersonnel;
use App\Http\Controllers\Personnel\ConsultationControllerPersonnel;

use App\Http\Controllers\Personnel\GuardianControllerPersonnel;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;   
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Notifications\NotificationController;
use App\Livewire\PreConsultationForm;
use App\Http\Controllers\HeaderController;
use App\Models\Consultation;

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth.multi')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    //Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    //Route::get('header', [HeaderController::class, 'index'])->name('header.index'); Remplace contenue dans AppServiceProvider.php
});

Route::prefix('utilisateur')->name('utilisateur.')->middleware('auth:guardian')->group(function(){
    Route::resource('children', ChildrenControllerUtilisateur::class)->names('children');
    Route::resource('appointment', AppointmentControllerUtilisateur::class)->names('appointment');
    Route::get('appointment/print/{appointment:slug}', [AppointmentControllerUtilisateur::class, 'printerFile'])->name('appointment.print');
    Route::resource('consultation', ConsultationControllerUtilisateur::class)->names('consultation');
    Route::post('consultation/storeSecond', [ConsultationControllerUtilisateur::class, 'storeSecond'])->name('consultation.storeSecond');
    Route::get('consultation/print/{consultation:id}', [ConsultationControllerUtilisateur::class, 'printerFile'])->name('consultation.print');
});

Route::prefix('personnel')->name('personnel.')->middleware('auth:web')->group(function(){

    Route::resource('children', ChildrenControllerPersonnel::class)->names('children');

    Route::resource('appointment', AppointmentControllerPersonnel::class)->names('appointment');
    Route::get('appointment/print/{appointment:slug}', [AppointmentControllerUtilisateur::class, 'printerFile'])->name('appointment.print');
    Route::get('appointment/{appointment}/validateAppointment', [AppointmentControllerPersonnel::class, 'validateAppointment'])->name('appointment.validateAppointment');
    Route::get('appointment/{appointment}/unvalidateAppointment', [AppointmentControllerPersonnel::class, 'unvalidateAppointment'])->name('appointment.unvalidateAppointment');

    Route::resource('consultation', ConsultationControllerPersonnel::class)->names('consultation');
    Route::post('consultation/storeSecond', [ConsultationControllerPersonnel::class, 'storeSecond'])->name('consultation.storeSecond');
    Route::get('consultation/{consultation}/validateConsultation', [ConsultationControllerPersonnel::class, 'validateConsultation'])->name('consultation.validateConsultation');
    Route::get('consultation/{consultation}/unvalidateConsultation', [ConsultationControllerPersonnel::class, 'unvalidateConsultation'])->name('consultation.unvalidateConsultation');
    Route::get('consultation/print/{consultation:id}', [ConsultationControllerUtilisateur::class, 'printerFile'])->name('consultation.print');

    Route::resource('guardian', GuardianControllerPersonnel::class)->names('guardian');
    Route::get('guardian/{guardian}/activateGuardian', [GuardianControllerPersonnel::class, 'activateGuardian'])->name('guardian.activateGuardian');
    Route::get('guardian/{guardian}/disableGuardian', [GuardianControllerPersonnel::class, 'disableGuardian'])->name('guardian.disableGuardian');



    Route::get('guardians/{guardian}/children', [AppointmentControllerPersonnel::class, 'getChildren'])
        ->name('appointment.get-children');
});




Route::resource('/appointment',AppointmentController::class);
//Route::get('all_views', [AppointmentController::class, 'all_views'])->name('all_views');
Route::get('printerFile', [AppointmentController::class, 'printerFile'])->name('printerFile');
Route::resource('/consultation',ConsultationController::class);
Route::get('/consultation/{id}/print', [ConsultationController::class, 'printerFile'])
    ->name('consultation.print');
Route::resource('/user', UserController::class);  

//Route::get('/pre-consultation', [PreConsultationForm::class, 'render'])->name('pre-consultation');

require __DIR__.'/auth.php';

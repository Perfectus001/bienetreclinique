<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Appointment\AppointmentController;
use App\Http\Controllers\Consultation\ConsultationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;   
use App\Http\Controllers\DashboardController;
use App\Livewire\PreConsultationForm;
use App\Http\Controllers\HeaderController;
use App\Models\Consultation;

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::resource('/appointment',AppointmentController::class);
Route::get('all_views', [AppointmentController::class, 'all_views'])->name('all_views');
Route::get('printerFile', [AppointmentController::class, 'printerFile'])->name('printerFile');
Route::resource('/consultation',ConsultationController::class);
Route::get('/consultation/{id}/print', [ConsultationController::class, 'printerFile'])
    ->name('consultation.print');
Route::resource('/user', UserController::class);  

//Route::get('/pre-consultation', [PreConsultationForm::class, 'render'])->name('pre-consultation');

require __DIR__.'/auth.php';

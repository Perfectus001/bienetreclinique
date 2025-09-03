@extends('back.app')
@section('title','Appointment| Demander')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Valider un rendez-vous</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pure Bien-Etre Clinique</a></li>
                                            <li class="breadcrumb-item active">rendez-vous</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
@endsection

@section('dashboard-content')

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <form action="{{ isset($appointment)? route('appointment.update', $appointment): route('appointment.create') }}" method="post">
                                         @csrf
                                                    @if (isset($appointment))
                                                    @method('PUT')
                                                    @endif
                                        <div class="mb-3 row">
                                            <label for="example-number-input" class="col-md-2 col-form-label">Nom complet</label>
                                            <div class="col-md-10">
                                                <input class="form-control" disabled type="text" value="{{isset($appointment) ? old( 'name',$appointment->name): old('name')}}"  placeholder="Enter Number" id="example-number-input">
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-datetime-local-input" class="col-md-2 col-form-label">Email</label>
                                            <div class="col-md-10">
                                                <input class="form-control" disabled type="text" value="{{isset($appointment) ? old( 'email',$appointment->email): old('email')}}"
                                                    id="example-datetime-local-input">
                                            </div>
                                        </div>
                                         <div class="mb-3 row">
                                            <label for="example-date-input" class="col-md-2 col-form-label">Telephone</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" disabled value="{{isset($appointment) ? old( 'telephone',$appointment->telephone): old('telephone')}}"
                                                    id="example-date-input">
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-date-input" class="col-md-2 col-form-label">Adresse</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" disabled value="{{isset($appointment) ? old( 'adresse',$appointment->adresse): old('adresse')}}"
                                                    id="example-date-input">
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-month-input" class="col-md-2 col-form-label">Date rendez-vous</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" disabled value="{{isset($appointment) ? old( 'adresse',$appointment->date_appointment): old('adresse')}}"
                                                    id="example-month-input">
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-month-input" class="col-md-2 col-form-label">Heure</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" disabled value="{{isset($appointment) ? old( 'adresse',$appointment->time_appointment): old('adresse')}}"
                                                    id="example-month-input">
                                            </div>
                                        </div>
                                       
                                        <div class="mb-3 row">
                                            <label class="col-md-2 col-form-label">Decision</label>
                                            <div class="col-md-10">
                                                <select class="form-select" required name="isActive">
                                                    <option></option>
                                                    <option value="1">Valider</option>
                                                    <option value="0">Rejeter</option>
                                                </select>
                                            </div>
                                        </div>
<div class="col-xl col-sm-6 align-self-end">
                                                            <div class="mb-3">
                                                                <button type="submit" class="btn btn-primary w-md"><i class="far fa-edit"></i> Valider le rendez-vous </button>
                                                            </div>
                                                        </div>
                                       
</form>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
@endsection
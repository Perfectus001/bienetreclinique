@extends('back.app')
@section('title','Appointment| Demander')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Prendre rendez-vous</h4>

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
                               
                                <div class="row">
                                    <div class="col-xl-3">
                                        <div class="card">
                                            <div class="card-body">

                                                <div class="d-flex gap-2">
                                                    <div class="flex-grow-1">
                                                        <select id='locale-selector' class="form-select"></select>
                                                    </div>
                                                    <button class="btn font-16 btn-primary" id="btn-new-event"><i class="mdi mdi-plus-circle-outline"></i> Prendre rendez-vous</button>
                                                </div>
                                            
                                               
                                                
                                                <div id="external-events" class="mt-2">
                                                    <br>
                                                    <p class="text-muted">Pure Bien-Être Clinique propose aux enfants des soins adaptés</p>
                                                    <div class="external-event fc-event bg-success" data-class="bg-success">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>psychologique
                                                    </div>
                                                    <div class="external-event fc-event bg-info" data-class="bg-info">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>éveil sensoriel
                                                    </div>
                                                    <div class="external-event fc-event bg-warning" data-class="bg-warning">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>nutrition saine
                                                    </div>
                                                    <div class="external-event fc-event bg-danger" data-class="bg-danger">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>accompagnement éducatif.
                                                    </div>
                                                </div>

                                                <div class="row justify-content-center mt-5">
                                                    <img src="assets/images/verification-img.png" alt="" class="img-fluid d-block">
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end col-->

                                    <div class="col-xl-9">
                                        <div class="card">
                                            <div class="card-body">
                                                <div id="calendar"></div>
                                            </div>
                                        </div>
                                    </div> <!-- end col -->

                                </div> 

                                <div style='clear:both'></div>


                                <!-- Add New Event MODAL -->
                                <div class="modal fade" id="event-modal" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header py-3 px-4 border-bottom-0">
                                                <h5 class="modal-title" id="modal-title">Prendez-vous</h5>

                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>

                                            </div>
                                            <div class="modal-body p-4">
                                                <form class="needs-validation"  action="{{route('appointment.store')}}" method="post">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Nom complet *:</label>
                                                                <input class="form-control" placeholder="Votre nom: "
                                                                    type="text" name="name" value="{{ Auth::guard('web')->check() ? Auth::user()->name : Auth::guard('guardian')->user()->full_name }}"  id="event-title" required value="" />
                                                                
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Email *:</label>
                                                                <input class="form-control" placeholder="Votre email"
                                                                    type="email" name="email" id="event-title" value="{{ Auth::guard('web')->check() ? Auth::user()->email : Auth::guard('guardian')->user()->email }}" required value="" />
                                                            </div>
                                                        </div>
                                                         <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Téléphone *:</label>
                                                                <input class="form-control" placeholder="EX: 21314151"
                                                                    type="number" name="telephone" id="event-title"  required value="" />
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Votre adresse *:</label>
                                                                <input class="form-control" placeholder="EX: Delmas 31"
                                                                    type="text" name="adresse" id="event-title"  required value="" />
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Date rendez-vous *:</label>
                                                                <input class="form-control" placeholder="Insert Event Name"
                                                                    type="date" name="date_appointment" id="event-title" required value="" />
                                                                <input type="hidden" name="isActive" value="0">
                                                                <input type="hidden" name="code_appointment" value="{{ str()->random(6) }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">L'heure de rendez-vous *:</label>
                                                                <input class="form-control" placeholder="EX: Delmas 31"
                                                                    type="time" name="time_appointment" id="event-title"  required value="" />
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Objet du rendez-vous *: </label><br>
                                                                
                                                               <textarea id="w3review" name="description" rows="3" cols="69">
</textarea>
                                                                
                                                            </div>
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-6">
                                                         
                                                        </div>
                                                        <div class="col-6 text-end">
                                                           <!-- <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Fermer</button>-->
                                                            <input type="submit" class="btn btn-success" id="btn-save-event" value="Fixer un rendez-vous
">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div> <!-- end modal-content-->
                                    </div> <!-- end modal dialog-->
                                </div>
                                <!-- end modal-->

                            </div>
                        </div>
@endsection
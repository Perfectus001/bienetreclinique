@extends('back.app')
@section('title','Appointment| Liste demande')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Mes notifications</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pure Bien-Etre Clinique</a></li>
                                            <li class="breadcrumb-item active">Messages</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>

@endsection

@section('dashboard-content')

                        <div class="row">
                            <div class="col-12">
                                <!-- Left sidebar -->
                                <div class="email-leftbar card">
                                    <button type="button" class="btn btn-danger btn-block waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#composemodal">
                                        Ecris un patient
                                    </button>
                                    <div class="mail-list mt-4">
                                        <a href="javascript: void(0);" class="active"><i class="bx bx-check-shield"></i> Accepter <span class="ms-1 float-end">({{ $count_valide }})</span></a>
                                        <a href="javascript: void(0);"><i class="bx bx-transfer-alt me-2"></i>En attente <span class="ms-1 float-end">({{ $count_valided }})</span></a>
                                       <!-- <a href="javascript: void(0);"><i class="mdi mdi-diamond-stone me-2"></i>Important</a>
                                        <a href="javascript: void(0);"><i class="mdi mdi-file-outline me-2"></i>Draft</a>
                                        <a href="javascript: void(0);"><i class="mdi mdi-email-check-outline me-2"></i>Sent Mail</a>
                                        <a href="javascript: void(0);"><i class="mdi mdi-trash-can-outline me-2"></i>Trash</a>-->
                                    </div>


                                </div>
                                <!-- End Left sidebar -->

                                <!-- Right Sidebar -->
                                <div class="email-rightbar mb-3">

                                    <div class="card">
                                        <!--<div class="btn-toolbar p-3" role="toolbar">
                                            <div class="btn-group me-2 mb-2 mb-sm-0">
                                                <button type="button" class="btn btn-primary waves-light waves-effect"><i class="fa fa-inbox"></i></button>
                                                <button type="button" class="btn btn-primary waves-light waves-effect"><i class="fa fa-exclamation-circle"></i></button>
                                                <button type="button" class="btn btn-primary waves-light waves-effect"><i class="far fa-trash-alt"></i></button>
                                            </div>
                                            <div class="btn-group me-2 mb-2 mb-sm-0">
                                                <button type="button" class="btn btn-primary waves-light waves-effect" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-folder"></i> <i class="mdi mdi-chevron-down ms-1"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="#">Updates</a>
                                                    <a class="dropdown-item" href="#">Social</a>
                                                    <a class="dropdown-item" href="#">Team Manage</a>
                                                </div>
                                            </div>
                                            <div class="btn-group me-2 mb-2 mb-sm-0">
                                                <button type="button" class="btn btn-primary waves-light waves-effect" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-tag"></i> <i class="mdi mdi-chevron-down ms-1"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="#">Updates</a>
                                                    <a class="dropdown-item" href="#">Social</a>
                                                    <a class="dropdown-item" href="#">Team Manage</a>
                                                </div>
                                            </div>

                                            <div class="btn-group me-2 mb-2 mb-sm-0">
                                                <button type="button" class="btn btn-primary waves-light waves-effect" data-bs-toggle="dropdown" aria-expanded="false">
                                                    More <i class="mdi mdi-dots-vertical ms-2"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="#">Mark as Unread</a>
                                                    <a class="dropdown-item" href="#">Mark as Important</a>
                                                    <a class="dropdown-item" href="#">Add to Tasks</a>
                                                    <a class="dropdown-item" href="#">Add Star</a>
                                                    <a class="dropdown-item" href="#">Mute</a>
                                                </div>
                                            </div>
                                        </div>-->
                                     @foreach ($data as $dat)
                                        <div class="card-body">
                                            <div class="d-flex mb-4">
                                                <div class="flex-shrink-0 me-3">
                                                   <img src="{{asset('back_auth/assets/images/users/user-dummy-img.jpg')}}" class="rounded-circle" height="36">
                                                </div>
                                                <div class="flex-grow-1">
                                                   
                                                    
                                                   
                                                    <h5 class="font-size-14 mt-1">{{ $dat->name}}</h5>
                                                    <small class="text-muted">{{$dat->email}}</small> |
                                                    <small class="text-muted">{{$dat->created_at}}</small>
                                                
                                                </div>
                                            </div>

                                            <h4 class="font-size-16">Reponse a votre demande</h4>

                                            <p>Bonjour,<br>
                                            Nous vous confirmons votre rendez-vous pédiatrique prévu le {{ $dat->date_appointment." à ".$dat->time_appointment  }} à la Clinique Bien-Être.
                    Merci d’avoir pris rendez-vous avec nous.
                    Bien cordialement,
                    L’équipe de la Clinique Bien-Être.
                    </p>
                                            <hr/>
                                            <a href="{{route('printerFile')}}" class="btn btn-secondary waves-effect mt-4"><i class="bx bxs-cloud-download"></i> Télécharger la fiche</a>
                                        </div>
 @endforeach
                                    </div>
                                </div>
                                <!-- card -->

                            </div>
                            <!-- end Col-9 -->

                        </div>
                        
            <!-- Modal -->
            <div class="modal fade" id="composemodal" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="composemodalTitle">New Message</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="To">
                                </div>

                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Subject">
                                </div>
                                <div class="mb-3">
                                    <form method="post">
                                        <textarea id="email-editor" name="area"></textarea>
                                    </form>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Send <i class="fab fa-telegram-plane ms-1"></i></button>
                        </div>
                    </div>
                </div>
            </div>

@endsection
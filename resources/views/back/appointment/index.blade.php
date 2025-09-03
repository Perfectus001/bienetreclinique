@extends('back.app')
@section('title','Appointment| Liste demande')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Rendez-vous</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pure Bien-Etre Clinique</a></li>
                                            <li class="breadcrumb-item active">Liste rendez-vous</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>

@endsection

@section('dashboard-content')
<div class="row">

@if(session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
@endif


<div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                                            <thead>
                                            <tr>
                                               
                                                <th>Nom</th>
                                                <th>Email</th>
                                                <th>Téléphone</th>
                                                <th>Status</th>
                                                <th>Code</th>
                                                <th>Date rendez-vous</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                          @foreach($appoint as $appointment)
                                            <tr>
                                           
                                                <td><strong>{{$appointment->name}}</strong></td>
                                               
                                               
                                                <td>{{$appointment->email}}</td>
                                                <td>{{$appointment->telephone}}</td>
                                                
                                                <td class="text-center">
                                                    @if($appointment->isActive==1)
                                                    <span class="badge badge-pill bg-success inv-badge">
                                                        ACCEPTER
                                                    </span>
                                                    @endif
                                                    @if($appointment->isActive==0)
                                                    <span class="badge badge-pill bg-danger inv-badge">
                                                         EN ATTENTE
                                                    </span>
                                                    @endif
                                                  
                                                </td>
                                                
                                                <td>{{$appointment->code_appointment}}</td>
                                                <td>{{$appointment->date_appointment." à ".$appointment->time_appointment}}</td>
                                                <td>{{$appointment->description}}</td>
                                                
                                               
                                                <td>
                                                <div class="dropdown dropdown-action">
                                                    <a href="" class="btn btn waves-light waves-effect" data-bs-toggle="dropdown" aria-expanded="false"> 
                                                     <i class="mdi mdi-dots-vertical ms-2"></i>
                                                     </a>
                                                <div class="dropdown-menu">
                                                    @can('admin-access')
                                                    <a class="dropdown-item" href="{{route('appointment.edit', $appointment)}}"><i class="bx bx-pencil"></i> Modifier</a>
                                                   @endcan
                                                    <a class="dropdown-item" href="" >
                                                    
                                                    <form action="{{ route('appointment.destroy', $appointment)}}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn text-red">
                                                        <i class="bx bxs-comment-detail"> </i> Supprimer
                                                        </button>
                                                    </form>
                                                    </a>
                                                </div>
                                            </div>
                                            </td>
                                            </tr>
                                          @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                  

                                </div>
                            </div> <!-- end col -->
           
@endsection
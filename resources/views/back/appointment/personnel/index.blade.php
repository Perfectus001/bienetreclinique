@extends('back.app')
@section('title','Clinique| Liste de Rendez-vous')
@section('dashboard-header')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Liste de Rendez-vous</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Bien-Etes </a></li>
                        <li class="breadcrumb-item active"> Clinique</li>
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
                    <th>Prénom de l'enfant</th>
                    <th>Nom de l'enfant</th>
                    <th>Sexe</th>
                    <th>Nom du tuteur</th>
                    <th>Date rendez-vous</th>
                    <th>Heure Rendez-vous</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($children as $child)
                    @foreach($child->appointments as $appointment)
                        <tr>
                            <td>{{$child->first_name}}</td>
                            <td>{{$child->last_name}}</td>
                            <td>{{$child->sex}}</td>
                            <td>{{ $child->guardian->full_name ?? 'N/A' }}</td>
                            <td>{{ $appointment->date_appointment ?? 'N/A' }}</td>
                            <td>{{ $appointment->appointment_time ?? 'N/A' }}</td>
                            <td>{{ $appointment->description ?? 'N/A' }}</td>
                            <td>
                                @if($appointment)
                                    @if($appointment->status == 'pending')
                                        <span class="badge bg-warning">En attente</span>
                                    @elseif($appointment->status == 'done')
                                        <span class="badge bg-success">Confirmé</span>
                                    @elseif($appointment->status == 'canceled')
                                        <span class="badge bg-danger">Annulé</span>
                                    @else
                                        <span class="badge bg-secondary">Inconnu</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($children)
                                    <a href="{{ route('personnel.appointment.show', $appointment) }}" class="btn btn-info btn-sm"><i class="fas fa-eye me-1"></i>Voir Détails</a>
                                @else
                                    <span class="text-muted">Aucune action disponible</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    
                @endforeach
                </tbody>
            </table>
        </div>
        

    </div>
</div>

@endsection
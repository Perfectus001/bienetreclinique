@extends('back.app')
@section('title','Clinique| Liste de Pre-Consultation')
@section('dashboard-header')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Liste de Pre-Consulation</h4>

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
                    <th>Date de Naissance</th>
                    <th>Sexe</th>
                    <th>Nom du tuteur</th>
                    <th>Date rendez-vous</th>
                    <th>Heure Rendez-vous</th>
                    <th>Consultation</th>
                    <th>Symptômes</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($child as $children)
                    @foreach ($children->consultations as $consultation)
                        <tr>
                            <td>{{$children->first_name}}</td>
                            <td>{{$children->last_name}}</td>
                            <td>{{$children->date_of_birth}}</td>
                            <td>{{ $children->sex }} </td>
                            <td>{{ $children->guardian->full_name ?? 'N/A' }}</td>
                            <td>{{ $consultation->appointment_date ?? 'N/A' }}</td>
                            <td>{{ $consultation->appointment_time ?? 'N/A' }}</td>
                            <td>{{ $consultation->type_consultation ?? 'N/A' }}</td>
                            <td>{{ $consultation->symptoms ?? 'N/A' }}</td>
                            <td>
                                @if($consultation)
                                    @if($consultation->status == 'scheduled')
                                        <span class="badge bg-warning">En attente</span>
                                    @elseif($consultation->status == 'done')
                                        <span class="badge bg-success">Acceptée</span>
                                    @else
                                        <span class="badge bg-danger">Annulée</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">N/A</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('utilisateur.consultation.show', $consultation) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye me-1"></i>Voir
                                </a>
                                <a href="{{ route('utilisateur.consultation.edit', $consultation) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </a>
                            </td>
                        
                    @endforeach
                
                @endforeach
                </tbody>
            </table>
        </div>
        

    </div>
</div> <!-- end col -->
           
@endsection
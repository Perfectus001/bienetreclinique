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
                    <th>Nom du Tuteur</th>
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
                <tr>
                    <td>{{$children->first_name}}</td>
                    <td>{{$children->last_name}}</td>
                    <td>{{$children->date_of_birth}}</td>
                    <td>{{$children->guardian->full_name}}</td>
                    <td>{{ $children->consultations[0]->appointment_date ?? 'N/A' }}</td>
                    <td>{{ $children->consultations[0]->appointment_time ?? 'N/A' }}</td>
                    <td>{{ $children->consultations[0]->reason ?? 'N/A' }}</td>
                    <td>{{ $children->consultations[0]->symptoms ?? 'N/A' }}</td>
                    <td>
                        @if($children->consultations[0])
                            @if($children->consultations[0]->status == 'scheduled')
                                <span class="badge bg-warning">En attente</span>
                            @elseif($children->consultations[0]->status == 'done')
                                <span class="badge bg-success">Confirmé</span>
                            @elseif($children->consultations[0]->status == 'canceled')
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
                            <a href="{{ route('consultation.show', $children->id) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('consultation.edit', $children->id) }}" class="btn btn-primary btn-sm">Éditer</a>
                        @else
                            <span class="text-muted">Aucune action disponible</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        

    </div>
</div> <!-- end col -->
           
@endsection
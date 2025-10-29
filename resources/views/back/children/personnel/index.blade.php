@extends('back.app')
@section('title','Clinique| Liste de Pre-Consultation')
@section('dashboard-header')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Liste d'Enfant</h4>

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
                    <th>Sex</th>
                    <th>Groupe Sanguin</th>
                    <th>Activité</th>
                    <th>Nom du Tuteur</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($child as $children)
                <tr>
                    <td>{{$children->first_name}}</td>
                    <td>{{$children->last_name}}</td>
                    <td>{{$children->date_of_birth}}</td>
                    <td>{{$children->sex}}</td>
                    <td>{{$children->blood_type}}</td>
                    <td>
                        @if($children)
                            @if($children->activity == 'regular')
                                <span class="badge bg-success">Régulière</span>
                            @elseif($children->activity == 'occasional')
                                <span class="badge bg-warning">Occasionnelle</span>
                            @else
                                <span class="badge bg-danger">Aucune</span>
                            @endif
                        @else
                            <span class="badge bg-secondary">N/A</span>
                        @endif
                    </td>
                    <td>{{ $children->guardian->full_name ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('personnel.children.show', $children) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye me-1"></i>Voir Détails</a>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        

    </div>
</div> <!-- end col -->

@endsection
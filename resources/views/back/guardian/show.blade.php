@extends('back.app')
@section('title','Clinique | Détails Rendez-vous')

@section('dashboard-header')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Détails Sur le tuteur</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Bien-Êtes</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('personnel.guardian.index') }}">Tuteur/Parent</a></li>
                        <li class="breadcrumb-item active">Détails</li>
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
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header bg-primary">
                <h5 class="card-title text-white mb-0">
                    <i class="fas fa-user-md me-2"></i>
                    Profil de {{ $guardian->full_name }} 
                </h5>
            </div>
            <div class="card-body">

                <!-- Section 1: Informations de l'enfant -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="text-primary border-bottom pb-2">
                            <i class="fas fa-child me-2"></i>Informations sur le tuteur/parent
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Nom Complet :</td>
                                <td>{{ $guardian->full_name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Numéro Identification :</td>
                                <td>{{ $guardian->identification_number }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Adresse :</td>
                                <td>{{ $guardian->address }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Téléphone :</td>
                                <td>{{ $guardian->phone }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Email :</td>
                                <td>{{ $guardian->email }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nombre d'enfant :</td>
                                <td>{{ $nombreEnfants }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">État :</td>
                                <td>
                                    @if($guardian)
                                        @if($guardian->is_active)
                                            <span class="badge bg-success fs-6">Activé</span>
                                        @else
                                            <span class="badge bg-danger fs-6">Non Activé</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary fs-6">N/A</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>
                <!-- Boutons d'actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('personnel.guardian.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <div>
                                <a href="{{ route('personnel.guardian.activateGuardian', $guardian) }}" class="btn btn-primary">
                                    <i class="fas fa-check me-1"></i>Activer
                                </a>
                                <a href="{{ route('personnel.guardian.disableGuardian', $guardian) }}" class="btn btn-primary">
                                    <i class="fas fa-times me-1"></i>Désactiver
                                </a>
                                <a href="{{ route('personnel.guardian.edit', $guardian) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </a>
                                <a href="{{ route('personnel.guardian.destroy', $guardian) }}" class="btn btn-primary">
                                    <i class="fas fa-trash me-1"></i>supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Style pour l'impression -->
<style>
@media print {
    .btn, .breadcrumb, .page-title-box {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

@endsection
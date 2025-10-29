@extends('back.app')
@section('title','Clinique | Détails Rendez-vous')

@section('dashboard-header')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Détails du rendez-vous</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Bien-Êtes</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('utilisateur.appointment.index') }}">Rendez-vous</a></li>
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
@if(session('error'))
    <div class="alert alert-danger">{{session('error')}}</div>
@endif
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header bg-primary">
                <h5 class="card-title text-white mb-0">
                    <i class="fas fa-user-md me-2"></i>
                    Rendez-vous de {{ $child->first_name }} {{ $child->last_name }}
                </h5>
            </div>
            <div class="card-body">

                <!-- Section 1: Informations de l'enfant -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="text-primary border-bottom pb-2">
                            <i class="fas fa-child me-2"></i>Informations sur l'enfant
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Prénom :</td>
                                <td>{{ $child->first_name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nom :</td>
                                <td>{{ $child->last_name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Date de naissance :</td>
                                <td>{{ \Carbon\Carbon::parse($child->date_of_birth)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Âge :</td>
                                <td>{{ \Carbon\Carbon::parse($child->date_of_birth)->age }} ans</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Sexe :</td>
                                <td>
                                    @if($child->sex == 'M')
                                        <span class="badge bg-info fs-6">Masculin</span>
                                    @else
                                        <span class="badge bg-pink fs-6">Féminin</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Adresse :</td>
                                <td>{{ $child->guardian->address }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Activité physique :</td>
                                <td>
                                    @switch($child->activity)
                                        @case('regular')
                                            <span class="badge bg-success fs-6">Régulière</span>
                                            @break
                                        @case('occasional')
                                            <span class="badge bg-warning fs-6">Occasionnelle</span>
                                            @break
                                        @case('none')
                                            <span class="badge bg-danger fs-6">Aucune</span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Groupe Sanguin :</td>
                                <td>{{ $child->blood_type }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Alimentation -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-info">Alimentation</h6>
                        <div class="d-flex gap-2 flex-wrap">
                            @if($child->feedings && $child->feedings->count() > 0)
                                @foreach($child->feedings as $feeding)
                                    @switch($feeding->feeding_type)
                                        @case('breastfeeding')
                                            <span class="">Allaitement maternel</span>
                                            @break
                                        @case('formula')
                                            <span class="">Lait infantile</span>
                                            @break
                                        @case('diversified')
                                            <span class="">Diversifié</span>
                                            @break
                                    @endswitch
                                @endforeach
                            @else
                                <span class="text-muted">Aucune information d'alimentation</span>
                            @endif
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section 2: Parent/Tuteur -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="text-primary border-bottom pb-2">
                            <i class="fas fa-users me-2"></i>Informations Parent/Tuteur
                        </h5>
                    </div>
                    @if($child->guardian)
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Nom complet :</td>
                                <td>{{ $child->guardian->full_name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Téléphone :</td>
                                <td>{{ $child->guardian->phone }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Email :</td>
                                <td>{{ $child->guardian->email }}</td>
                            </tr>
                        </table>
                    </div>
                    @else
                        <div class="col-12">
                            <p class="text-muted">Aucune information de tuteur disponible.</p>
                        </div>
                    @endif
                </div>

                <hr>

                <!-- Section 4: Fiche de pré-consultation -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="text-primary border-bottom pb-2">
                            <i class="fas fa-clipboard-list me-2"></i>Fiche de Rendez-vous
                        </h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Description :</td>
                                <td>{{ $appointment->description }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Date d'apparition :</td>
                                <td>{{ $appointment->date_appointment }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Heure du rendez-vous :</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Statut :</td>
                                <td>
                                    @if($appointment->status == 'pending')
                                        <span class="badge bg-warning fs-6">En attente</span>
                                    @elseif($appointment->status == 'done')
                                        <span class="badge bg-success fs-6">Confirmé</span>
                                    @elseif($appointment->status == 'canceled')
                                        <span class="badge bg-danger fs-6">Annulé</span>
                                    @else
                                        <span class="badge bg-secondary fs-6">Inconnu</span>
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
                            <a href="{{ route('personnel.appointment.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <div>
                                <a href="{{ route('personnel.appointment.validateAppointment', $appointment) }}" class="btn btn-primary">
                                    <i class="fas fa-check me-1"></i>Approuver
                                </a>
                                <a href="{{ route('personnel.appointment.unvalidateAppointment', $appointment) }}" class="btn btn-primary">
                                    <i class="fas fa-times me-1"></i>Non Approuver
                                </a>
                                <a href="{{ route('personnel.appointment.edit', $appointment) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </a>
                                <a href="{{ route('personnel.appointment.print', $appointment) }}" class="btn btn-success">
                                    <i class="fas fa-print me-1"></i>Imprimer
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
@extends('back.app')
@section('title','Clinique | Détails Consultation')

@section('dashboard-header')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Détails de la Consultation</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Bien-Êtes</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('utilisateur.consultation.index') }}">Consultations</a></li>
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
                    Consultation de {{ $child->first_name }} {{ $child->last_name }}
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
                        </table>
                    </div>
                </div>

                <!-- Sommeil et Scolarité -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-body">
                                <h6 class="text-info">Scolarité</h6>
                                <p><strong>Scolarisé :</strong> 
                                    @if($child->is_schooled == 1)
                                        <span class="badge bg-success fs-6">Oui</span>
                                        @if($child->school_level)
                                            <br><small class="text-muted">Niveau : {{ $child->school_level }}</small>
                                        @endif
                                    @else
                                        <span class="badge bg-danger fs-6">Non</span>
                                    @endif
                                </p>
                            </div>
                        </div>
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

                <!-- Section 3: Antécédents Médicaux -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="text-primary border-bottom pb-2">
                            <i class="fas fa-notes-medical me-2"></i>Antécédents Médicaux
                        </h5>
                    </div>
                </div>

                <!-- Hospitalisation -->
                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-warning">Hospitalisation</h6>
                        @if($child->hospitalizations->count() > 0)
                        @php $count = $child->hospitalizations->count() - 1; @endphp
                            
                            <div class="alert alert-info">
                                <strong>Raison :</strong> {{ $child->hospitalizations[$count]->reason }}<br>
                                <strong>Date :</strong> {{ \Carbon\Carbon::parse($child->hospitalizations[$count]->hospitalization_date)->format('d/m/Y') }}<br>
                                @if($child->hospitalizations[$count]->history_of_illness)
                                    <strong>Antécédent :</strong> {{ $child->hospitalizations[$count]->history_of_illness }}
                                @endif
                            </div>
                            
                        @else
                            <p><span class="badge bg-success">Aucune hospitalisation</span></p>
                        @endif
                    </div>
                </div>

                <!-- Chirurgie -->
                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-warning">Chirurgie</h6>
                        @if($child->surgeries->count() > 0)
                        @php $count = $child->surgeries->count()- 1; @endphp
                            <div class="alert alert-info">
                                <strong>Type :</strong> {{ $child->surgeries[$count]->surgery_name }}<br>
                                <strong>Date :</strong> {{ \Carbon\Carbon::parse($child->surgeries[$count]->surgery_date)->format('d/m/Y') }}
                            </div>
                           
                        @else
                            <p><span class="badge bg-success">Aucune chirurgie</span></p>
                        @endif
                    </div>
                </div>

                <!-- Vaccination -->
                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-success">Vaccination</h6>
                        @if($child->vaccinations->count() > 0)
                        @php $count = $child->vaccinations->count() - 1; @endphp
                                <div class="alert alert-success">
                                    <strong>Carnet à jour :</strong> <span class="badge bg-success">Oui</span><br>
                                    @if($child->vaccinations[$count]->vaccine_name)
                                        <strong>Dernier vaccin :</strong> {{ $child->vaccinations[$count]->vaccine_name }}<br>
                                        <strong>Date :</strong> {{ \Carbon\Carbon::parse($child->vaccinations[$count]->vaccination_date)->format('d/m/Y') }}<br>
                                        @if($child->vaccinations[$count]->vaccinationInfo)
                                            <strong>Informations :</strong> {{ $child->vaccinations[$count]->vaccinationInfo }}
                                        @endif
                                    @endif
                                </div>
                        @else
                            <p><span class="badge bg-danger">Carnet non à jour</span></p>
                        @endif
                    </div>
                </div>

                <!-- Maladie Héréditaire -->
                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-danger">Maladie Héréditaire</h6>
                        @if($child->familyHistories->count() > 0)
                            @php $count = $child->familyHistories->count() - 1; @endphp
                                <div class="alert alert-danger">
                                    <strong>Maladie :</strong> {{ $child->familyHistories[$count]->disease_name }}<br>
                                    <strong>Origine :</strong> {{ $child->familyHistories[$count]->family_relation }}
                                </div>

                        @else
                            <p><span class="badge bg-success">Aucune maladie héréditaire connue</span></p>
                        @endif
                    </div>
                </div>

                <!-- Allergie -->
                <div class="row mb-3">
                    <div class="col-12">
                        <h6 class="text-danger">Allergies</h6>
                        @if($child->allergies->count() > 0)
                        @php $count = $child->allergies->count() - 1; @endphp
                            <div class="alert alert-danger">
                                <strong>Élément :</strong> {{ $child->allergies[$count]->allergy_name }}<br>
                                <strong>Réaction :</strong> {{ $child->allergies[$count]->reaction }}<br>
                                @if($child->allergies[$count]->treatment)
                                    <strong>Traitement :</strong> {{ $child->allergies[$count]->treatment }}
                                @endif
                            </div>
                        
                        @else
                            <p><span class="badge bg-success">Aucune allergie connue</span></p>
                        @endif
                    </div>
                </div>

                <hr>

                <!-- Section 4: Fiche de pré-consultation -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="text-primary border-bottom pb-2">
                            <i class="fas fa-clipboard-list me-2"></i>Fiche de Pré-consultation
                        </h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                    
                                <div class="card-body">
                                    <h6 class="text-info">Sommeil</h6>
                                    <p><strong>Dort bien :</strong> 
                                        @if($consultation->sleeps_well == 1)
                                            <span class="badge bg-danger">Oui</span>
                                        @else
                                            <span class="badge bg-success">Non</span>
                                            @if($child->sleep_hours)
                                                <br><small class="text-muted">Niveau : {{ $consultation->sleep_hours }}</small>
                                            @endif
                                        @endif
                                    </p>
                                </div>
                            </tr>
                            <tr>
                                <td class="fw-bold">Symptômes actuels :</td>
                                <td>{{ $consultation->symptoms }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Date d'apparition :</td>
                                <td>{{ \Carbon\Carbon::parse($consultation->symptom_start_date)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Date du rendez-vous :</td>
                                <td>{{ \Carbon\Carbon::parse($consultation->appointment_date)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Heure du rendez-vous :</td>
                                <td>{{ \Carbon\Carbon::parse($consultation->appointment_time)->format('H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold">Raison principale :</td>
                                <td>{{ $consultation->reason }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Préoccupations des parents :</td>
                                <td>{{ $consultation->other_concerns }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Question au médecin :</td>
                                <td>{{ $consultation->Specific_Question }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Boutons d'actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('personnel.consultation.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                            </a>
                            <div>
                                <a href="{{ route('personnel.consultation.validateConsultation', $consultation) }}" class="btn btn-primary">
                                    <i class="fas fa-check me-1"></i>Approuver
                                </a>
                                <a href="{{ route('personnel.consultation.unvalidateConsultation', $consultation) }}" class="btn btn-primary">
                                    <i class="fas fa-times me-1"></i>Non Approuver
                                </a>
                                <a href="{{ route('personnel.consultation.edit', $consultation) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </a>
                                <a href="{{ route('utilisateur.consultation.print', $consultation) }}" class="btn btn-success">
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
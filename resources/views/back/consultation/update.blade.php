@extends('back.app')
@section('title','Clinique| Pre-Consultation')
@section('dashboard-header')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Pre-Consulation</h4>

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
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    
                    <form action="{{ route('consultation.update', $child->id) }}" method="POST" enctype="multipart/form-data" id="preconsultationForm">
                    @csrf
                    @method('PUT')
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                        <div id="vertical-example" class="vertical-wizard">
                            <!-- Seller Details -->
                            
                            <h3>Infos Enfant</h3>
                            
                            <section>
                                <h5>Information sur l'enfant</h5>
                                <hr>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-firstname-input">Prénom de l'enfant</label>
                                                <input type="text" class="form-control"
                                                    id="verticalnav-firstname-input" 
                                                    name="firstname" value="{{ old('firstname', $child->first_name) }}" required placeholder="Gerald">
                                                @error('firstname')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-lastname-input">Nom de l'enfant</label>
                                                <input type="text" class="form-control"  name="lastname" value="{{ old('lastname', $child->last_name) }}"
                                                    required id="verticalnav-lastname-input" placeholder="JOSEPH">
                                                @error('lastname')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-date_naiss-input">Date de naissance de l'enfant</label>
                                                <input type="date" class="form-control" id="verticalnav-date_naiss-input" 
                                                required  name="date_naiss" value="{{ old('date_naiss', $child->date_of_birth) }}">
                                                @error('date_naiss')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label>Sexe de l'enfant</label>
                                                <select class="form-select" required name="sexe" >
                                                    <option value=""></option>
                                                        <option value="M" {{ old('sexe', $child->sex) == 'M' ? 'selected' : '' }}>M</option>
                                                        <option value="F" {{ old('sexe', $child->sex) == 'F' ? 'selected' : '' }}>F</option>
                                                </select>
                                                @error('sexe')
                                                <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-adresse-input">Adresse de l'enfant</label>
                                                <input type="text" class="form-control"  name="adresse" value="{{ old('adresse', $child->address) }}"
                                                required id="verticalnav-adresse-input"
                                                placeholder="45, Rue Faustin 1er, Delmas 75">
                                                @error('adresse')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-activity-input">Activité Physique</label>
                                                <select class="form-select" required name="activity" >
                                                    <option value=""></option>
                                                        <option value="regular" {{ old('activity', $child->activity) == 'regular' ? 'selected' : '' }}>Régulière</option>
                                                        <option value="occasional" {{ old('activity', $child->activity) == 'occasional' ? 'selected' : '' }}>Occasionnelle</option>
                                                        <option value="none" {{ old('activity', $child->activity) == 'none' ? 'selected' : '' }}>Aucune</option>
                                                </select>
                                                @error('activity')
                                                <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="d-block mb-3" for="verticalnav-sommeil-input">L’enfant dort-il bien ?</label>
                                            
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="sommeil"  id="sommeilRadio1" value="1" {{ old('sommeil', $child->sleeps_well) == '1' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="sommeilRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="sommeil" id="sommeilRadio2" value="0" {{ old('sommeil', $child->sleeps_well) == '0' ? 'checked' : '' }}>
                                                    <label  class="form-check-label" for="sommeilRadio2">Oui</label>
                                                </div>  
                                                @error('sommeil')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="nSommeilDiv">
                                                <label for="verticalnav-nSommeil-input">Niveau de sommeil</label>
                                                <select class="form-select" name="nSommeil" >
                                                    <option value=""></option>
                                                        <option value="Moins de 8H" {{ old('nSommeil', $child->sleep_hours) == 'Moins de 8H' ? 'selected' : '' }}>Moins de 8H</option>
                                                        <option value="8H à 10H" {{ old('nSommeil', $child->sleep_hours) == '8H à 10H' ? 'selected' : '' }}>8H à 10H</option>
                                                        <option value="11H à 13H" {{ old('nSommeil', $child->sleep_hours) == '11H à 13H' ? 'selected' : '' }}>11H à 13H</option>
                                                        <option value="14H et plus" {{ old('nSommeil', $child->sleep_hours) == '14H et plus' ? 'selected' : '' }}>14H et plus</option>
                                                </select>
                                                @error('nSommeil')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-9">
                                            <label for="verticalnav-feeding-input">Alimentation</label>
                                            <div class="mb-3">
                                                @php
                                                    // Récupérer les types d'alimentation existants depuis la base
                                                    $existingFeedings = $child->feedings->pluck('feeding_type')->toArray();
                                                @endphp
                                                <div class="form-check form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="formCheckcolor1" name="feeding[]" value="breastfeeding"
                                                    {{ (is_array(old('feeding',$existingFeedings)) && in_array('breastfeeding', old('feeding', $existingFeedings))) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="formCheckcolor1">
                                                        Allaitement maternel
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="formCheckcolor2" name="feeding[]" value="formula"
                                                    {{ (is_array(old('feeding', $existingFeedings)) && in_array('formula', old('feeding', $existingFeedings))) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="formCheckcolor2">
                                                        Lait infantile
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="formCheckcolor3" name="feeding[]" value="diversified"
                                                    {{ (is_array(old('feeding', $existingFeedings)) && in_array('diversified', old('feeding', $existingFeedings))) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="formCheckcolor3">
                                                        Diversifié
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="d-block mb-3" for="verticalnav-school-input">L’enfant est-il scolarisé ?</label>
                                            
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="school"  id="schoolRadio1" value="0" {{ old('school', $child->is_schooled) == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="schoolRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="school" id="schoolRadio2" value="1" {{ old('school', $child->is_schooled) == '1' ? 'checked' : '' }}>
                                                    <label  class="form-check-label" for="schoolRadio2">Oui</label>
                                                </div> 
                                                @error('school')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror 
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="nSchoolDiv">
                                                <label for="verticalnav-nSchool-input">Niveau scolaire</label>
                                                <select class="form-select" name="nSchool" >
                                                    <option value=""></option>
                                                    <option value="Préscolaire 1" {{ old('nSchool', $child->school_level) == 'Préscolaire 1' ? 'selected' : '' }}>Préscolaire 1</option>
                                                    <option value="Préscolaire 2" {{ old('nSchool', $child->school_level) == 'Préscolaire 2' ? 'selected' : '' }}>Préscolaire 2</option>
                                                    <option value="Préscolaire 3" {{ old('nSchool', $child->school_level) == 'Préscolaire 3' ? 'selected' : '' }}>Préscolaire 3</option>
                                                    <option value="1ère Année" {{ old('nSchool', $child->school_level) == '1ère Année' ? 'selected' : '' }}>1ère Année</option>
                                                    <option value="2ème Année" {{ old('nSchool', $child->school_level) == '2ème Année' ? 'selected' : '' }}>2ème Année</option>
                                                    <option value="3ème Année" {{ old('nSchool', $child->school_level) == '3ème Année' ? 'selected' : '' }}>3ème Année</option>
                                                    <option value="4ème Année" {{ old('nSchool', $child->school_level) == '4ème Année' ? 'selected' : '' }}>4ème Année</option>
                                                    <option value="5ème Année" {{ old('nSchool', $child->school_level) == '5ème Année' ? 'selected' : '' }}>5ème Année</option>
                                                    <option value="6ème Année" {{ old('nSchool', $child->school_level) == '6ème Année' ? 'selected' : '' }}>6ème Année</option>
                                                    <option value="7ème Année" {{ old('nSchool', $child->school_level) == '7ème Année' ? 'selected' : '' }}>7ème Année</option>
                                                    <option value="8ème Année" {{ old('nSchool', $child->school_level) == '8ème Année' ? 'selected' : '' }}>8ème Année</option>
                                                    <option value="9ème Année" {{ old('nSchool', $child->school_level) == '9ème Année' ? 'selected' : '' }}>9ème Année</option>
                                                </select>
                                                @error('nSchool')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                            </section>

                            <h3>Info Parent/Tuteur</h3>
                            <section>
                                <h5>Information sur la personne responsable</h5>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-parentFullname-input">Nom du parent/tuteur</label>
                                            <input type="text" class="form-control"
                                                id="verticalnav-parentFullname-input" value="{{ old('parentFullname', $child->guardian->full_name) }}"
                                                name="parentFullname" required placeholder="John DOE">
                                            @error('parentFullname')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-phone_tuteur-input">Phone</label>
                                            <input type="text" class="form-control"  name="phone_tuteur" value="{{ old('phone_tuteur', $child->guardian->phone) }}"
                                                required id="verticalnav-phone_tuteur-input" placeholder="0000-0000">
                                            @error('phone_tuteur')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-email_tuteur-input">Email</label>
                                            <input type="email" class="form-control"
                                                id="verticalnav-email_tuteur-input" value="{{ old('email_tuteur', $child->guardian->email) }}"
                                                name="email_tuteur" required placeholder="johndoe@example.com">
                                            @error('email_tuteur')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-lien_tuteur-input">Lien</label>
                                            <input type="text" class="form-control"  name="lien_tuteur" value="{{ old('lien_tuteur', $child->guardian->relation) }}"
                                                required id="verticalnav-lien_tuteur-input" placeholder="Mere, Père, Oncle">
                                            @error('lien_tuteur')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- Company Document -->
                            <h3>Antéc. Médicaux</h3>
                            <section>
                                <h5>Hospitalisation</h5>
                                <hr>
                                    <div class="row">
                                        @php 
                                            $latestHospitalization = $child->hospitalizations->last(); 
                                        @endphp
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="d-block mb-3" for="verticalnav-pancard-input">L’enfant a-t-il déjà été hospitalisé ?</label>
                                            
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="hospitalise"  id="hospitaliseRadio1" value="0" 
                                                    {{ old('hospitalise', $latestHospitalization ? '1' : '0') == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="hospitaliseRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="hospitalise" id="hospitaliseRadio2" value="1"
                                                    {{ old('hospitalise', $latestHospitalization ? '1' : '0') == '1' ? 'checked' : '' }}>
                                                    <label  class="form-check-label" for="hospitaliseRadio2">Oui</label>
                                                </div>
                                                @error('hospitalise')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="reasonDiv">
                                                <label for="verticalnav-reason-input">Raison</label>
                                                <input type="text" class="form-control" name="reason" 
                                                    id="verticalnav-reason-input" value="{{ old('reason', $latestHospitalization ? $latestHospitalization->reason : '') }}">
                                                @error('reason')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="hospitalization_dateDiv">
                                                <label for="verticalnav-hospitalization_date-input">Date d'hospitalisation</label>
                                                <input type="date" class="form-control"  name="hospitalization_date" value="{{ old('hospitalization_date', $latestHospitalization ? $latestHospitalization->hospitalization_date : '') }}"
                                                    id="verticalnav-hospitalization_date-input">
                                                @error('hospitalization_date')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="history_of_illnessDiv">
                                                <label for="verticalnav-history_of_illness-input">Antécédent de Maladie</label>
                                                <input type="text" class="form-control"  name="history_of_illness" value="{{ old('history_of_illness', $latestHospitalization ? $latestHospitalization->history_of_illness : '') }}"
                                                    id="verticalnav-history_of_illness-input" placeholder="Asthme, Epilepsie, Diabète">
                                                @error('history_of_illness')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <!--------->
                                    <h5 class="mt-3">Chirurgie</h5>
                                    <hr>
                                    <div class="row">
                                        @php
                                            $lastSurgeries = $child->surgeries->last();
                                        @endphp
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="d-block mb-3" for="verticalnav-pancard-input">L’enfant a-t-il déjà Subie d'intervention chirurgicale?</label>
                                            
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="surgerie"  id="surgerieRadio1" value="0"
                                                    {{ old('surgerie', $lastSurgeries ? '1' : '0') == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="surgerieRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="surgerie" id="surgerieRadio2" value="1"
                                                    {{ old('surgerie', $lastSurgeries ? '1' : '0') == '1' ? 'checked' : '' }}>
                                                    <label  class="form-check-label" for="surgerieRadio2">Oui</label>
                                                </div>  
                                                @error('surgerie')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="surgerieTypeDiv">
                                                <label for="verticalnav-surgerieType-input">Quelle type</label>
                                                <input type="text" class="form-control"  name="surgerieType" value="{{ old('surgerieType', $lastSurgeries ? $lastSurgeries->surgery_name : '') }}"
                                                    id="verticalnav-surgerieType-input" placeholder="Appendicite, Hernie, Amigdalite">
                                                @error('surgerieType')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="surgerie_dateDiv">
                                                <label for="verticalnav-surgerie_date-input">Date d'intervention chirurgicale</label>
                                                <input type="date" class="form-control"  name="surgerie_date" value="{{ old('surgerie_date', $lastSurgeries ? $lastSurgeries->surgery_date : '') }}"
                                                    id="verticalnav-surgerie_date-input">
                                                @error('surgerie_date')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                        <!--------->
                                    <h5 class="mt-3">Vaccination</h5>
                                    <hr>
                                    <div class="row">
                                        @php
                                            $lastVaccination = $child->vaccinations->last();
                                        @endphp
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="d-block mb-3" for="verticalnav-vaccination-input">Carnet de vaccination à jour</label>
                                            
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="vaccination"  id="vaccinationRadio1" value="0"
                                                    {{ old('vaccination', $lastSurgeries ? '1' : '0') == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="vaccinationRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="vaccination" id="vaccinationRadio2" value="1"
                                                    {{ old('vaccination', $lastSurgeries ? '1' : '0') == '1' ? 'checked' : '' }}>
                                                    <label  class="form-check-label" for="vaccinationRadio2">Oui</label>
                                                </div>  
                                                @error('vaccination')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="vaccinNameDiv">
                                                <label for="verticalnav-vaccinName-input">Dernier Vaccin reçu</label>
                                                <input type="text" class="form-control"  name="vaccinName" value="{{ old('vaccinName', $lastSurgeries ? $lastSurgeries->vaccine_name : '') }}"
                                                    id="verticalnav-vaccinName-input" placeholder="Ex: BCG">
                                                @error('vaccinName')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="vaccin_dateDiv">
                                                <label for="verticalnav-vaccin_date-input">Date du dernier vaccin reçu</label>
                                                <input type="date" class="form-control"  name="vaccin_date" value="{{ old('vaccin_date', $lastSurgeries ? $lastSurgeries->vaccine_date : '') }}"
                                                    id="verticalnav-vaccin_date-input">
                                                @error('vaccin_date')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="vaccinationInfoDiv">
                                                <label for="verticalnav-vaccinationInfo-input">Informations supplémentaires</label>
                                                <input type="text" class="form-control"  name="vaccinationInfo" value="{{ old('vaccinationInfo', $lastSurgeries ? $lastSurgeries->vaccinationInfo : '') }}"
                                                    id="verticalnav-vaccinationInfo-input" placeholder="Ex: Vaccin BCG fait à la naissance">
                                                @error('vaccinationInfo')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <h5 class="mt-3">Maladie Héréditaire</h5>
                                    <hr>
                                    <div class="row">
                                        @php
                                            $lastFamilyHistories = $child->familyHistories->last();
                                        @endphp
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="d-block mb-3" for="verticalnav-diseaseFam-input">Maladie héréditaire connue dans la famille</label>
                                            
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="diseaseFam"  id="diseaseFamRadio1" value="0"
                                                    {{ old('diseaseFam', $lastFamilyHistories ? '1' : '0') == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="diseaseFamRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="diseaseFam" id="diseaseFamRadio2" value="1"
                                                    {{ old('diseaseFam', $lastFamilyHistories ? '1' : '0') == '1' ? 'checked' : '' }}>
                                                    <label  class="form-check-label" for="diseaseFamRadio2">Oui</label>
                                                </div>  
                                                @error('diseaseFam')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="diseaseNameDiv">
                                                <label for="verticalnav-diseaseName-input">Nom maladie</label>
                                                <input type="text" class="form-control"  name="diseaseName" 
                                                    value="{{ old('diseaseName', $lastFamilyHistories ? $lastFamilyHistories->disease_name : '') }}"
                                                    id="verticalnav-diseaseName-input" placeholder="Diabète, Hypertension, Cancer">
                                                @error('diseaseName')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="family_relationDiv">
                                                <label for="verticalnav-family_relation-input">Origine familiale</label>
                                                <input type="text" class="form-control"  name="family_relation" value="{{ old('family_relation', $lastFamilyHistories ? $lastFamilyHistories->family_relation : '') }}"
                                                    id="verticalnav-family_relation-input" placeholder="Père || Mère">
                                                @error('family_relation')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <h5 class="mt-3">Allergie</h5>
                                    <hr>
                                    <div class="row">
                                        @php
                                            $lastAllergies = $child->allergies->last();
                                        @endphp
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="d-block mb-3" for="verticalnav-allergie-input">Allergie</label>
                                            
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="allergie"  id="allergieRadio1" value="0"
                                                    {{ old('allergie', $lastAllergies ? '1' : '0') == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="allergieRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="allergie" id="allergieRadio2" value="1"
                                                    {{ old('allergie', $lastAllergies ? '1' : '0') == '1' ? 'checked' : '' }}>
                                                    <label  class="form-check-label" for="allergieRadio2">Oui</label>
                                                </div> 
                                                @error('allergie')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror 
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="allergieNameDiv">
                                                <label for="verticalnav-allergieName-input">Element allergie</label>
                                                <input type="text" class="form-control"  name="allergieName" 
                                                value="{{ old('allergieName', $lastAllergies ? $lastAllergies->allergy_name  : '') }}"
                                                    id="verticalnav-allergieName-input" placeholder="Pollen, Poisson, Arachide">
                                                @error('allergieName')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="allergieReactDiv">
                                                <label for="verticalnav-allergieReact-input">Reaction</label>
                                                <input type="text" class="form-control"  name="allergieReact" 
                                                    value="{{ old('allergieReact', $lastAllergies ? $lastAllergies->reaction  : '') }}"
                                                    id="verticalnav-allergieReact-input" placeholder="Eruption cutanée, Gonflement, Difficulté respiratoire">
                                                @error('allergieReact')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="allergieTraitementDiv">
                                                <label for="verticalnav-allergieTraitement-input">Traitement medicamentaux utilisé</label>
                                                <input type="text" class="form-control"  name="allergieTraitement" 
                                                value="{{ old('allergieTraitement', $lastAllergies ? $lastAllergies->treatment : '') }}"
                                                    id="verticalnav-allergieTraitement-input" placeholder="Antihistaminiques, Corticostéroïdes">
                                                @error('allergieTraitement')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                            </section>

                            <!-- Bank Details -->
                            <h3>Fiche pre-Consultation</h3>
                            <section> 
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-symptome-input">Symptome actuel</label>
                                            <input type="text" class="form-control"  name="symptome" 
                                                value="{{ old('symptome', $consultation->symptoms) }}"
                                                required id="verticalnav-symptome-input" placeholder="Fièvre, Toux, Maux de tête">
                                            @error('symptome')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-symptome_date-input">Date d'apparution des symptomes</label>
                                            <input type="date" class="form-control"  name="symptome_date" value="{{ old('symptome_date', $consultation->symptom_start_date) }}"
                                                required id="verticalnav-symptome_date-input">
                                            @error('symptome_date')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-appointment_date-input">Date du rendez-vous</label>
                                            <input type="date" class="form-control"  name="appointment_date" value="{{ old('appointment_date', $consultation->appointment_date) }}"
                                                required id="verticalnav-appointment_date-input">
                                            @error('appointment_date')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-appointment_time-input">Heure du rendez-vous</label>
                                            <input type="time" class="form-control"  name="appointment_time" value="{{ old('appointment_time', $consultation->appointment_time) }}"
                                                required id="verticalnav-appointment_time-input" step="900">
                                            @error('appointment_time')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-Specific_Question-input">Question spécifique au médecin</label>
                                            <input type="text" class="form-control"  name="Specific_Question" value="{{ old('Specific_Question', $consultation->Specific_Question) }}"
                                                required id="verticalnav-Specific_Question-input">
                                            @error('Specific_Question')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-other_concerns-input">Autres préoccupations des parents</label>
                                            <input type="text" class="form-control"  name="other_concerns" value="{{ old('other_concerns', $consultation->other_concerns) }}"
                                                required id="verticalnav-other_concerns-input">
                                            @error('other_concerns')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label for="verticalnav-reasonConsultation-input">Raison principale de la visite</label>
                                            <input type="text" class="form-control"  name="reasonConsultation" value="{{ old('reasonConsultation', $consultation->reason) }}"
                                                required id="verticalnav-reasonConsultation-input">
                                            @error('reasonConsultation')
                                                <div class="text-danger">{{$message}}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                    
                            </section>
                            
                            <!-- Confirm Details -->
                            <h3>Terminer</h3>
                            <section>
                                <div class="row justify-content-center">
                                    <div class="col-lg-6">
                                        <div class="text-center">
                                            <div class="mb-4">
                                                <i class="mdi mdi-check-circle-outline text-success display-4"></i>
                                            </div>
                                            <div>
                                                <h5>Confirmation des information</h5>
                                                <input type="submit" id="OK" class="btn btn-success waves-effect btn-label waves-light"  value="Mise à Jour">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            
                        </div>
                    
                    </form>
                </div>
                <!-- end card body -->
            </div>
            <!-- end card -->
        </div>
        <!-- end col -->
    </div>
@endsection


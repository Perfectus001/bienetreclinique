@extends('back.app')
@section('title','Enfant | Enregistrement')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Enregistrer un enfant</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pure Bien-Etre Clinique</a></li>
                                            <li class="breadcrumb-item active">Enregistrement</li>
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
                    <h4 class="card-title mb-4">Formulaire d'enregistrement d'un enfant</h4>
                    <form action="{{route('personnel.children.store')}}" method="POST" enctype="multipart/form-data">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                        @csrf
                        <h5>Information sur l'enfant</h5>
                                <hr>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="form-label">Nom du Tuteur/Parent:</label>
                                                <select id="guardian_id" class="form-select" name="guardian_id">
                                                    <option value="">-- Choisir un tuteur --</option>
                                                    @foreach ($guardians as $guardian)
                                                        <option value="{{ $guardian->id }}" {{ old('guardian_id') == $guardian->id ? 'selected' : '' }}>
                                                            {{ $guardian->full_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('guardian_id')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-firstname-input">Prénom de l'enfant</label>
                                                <input type="text" class="form-control"
                                                    id="verticalnav-firstname-input" 
                                                    name="firstname" value="{{ old('firstname') }}" required placeholder="Gerald">
                                                @error('firstname')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-lastname-input">Nom de l'enfant</label>
                                                <input type="text" class="form-control"  name="lastname" value="{{ old('lastname') }}"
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
                                                <div class="input-group" id="datepicker1">
                                                    <input type="text" 
                                                        class="form-control" 
                                                        id="verticalnav-date_naiss-input" 
                                                        name="date_naiss"
                                                        placeholder="dd M, yyyy"
                                                        data-date-format="dd M, yyyy" 
                                                        data-date-container='#datepicker1' 
                                                        data-provide="datepicker"
                                                        required
                                                        value="{{ old('date_naiss') }}">
                                                    <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                </div><!-- input-group -->
                                                @error('date_naiss')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label>Sexe de l'enfant</label>
                                                <select class="form-select" required name="sexe" >
                                                    <option value=""></option>
                                                        <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>M</option>
                                                        <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>F</option>
                                                </select>
                                                @error('sexe')
                                                <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3" id="bloodGroupDiv">
                                                <label for="verticalnav-bloodGroup-input">Groupe sanguin</label>
                                                <select class="form-select" name="blood_group" id="verticalnav-bloodGroup-input" required>
                                                    <option value=""></option>
                                                    <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                                                    <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                                    <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                                                    <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                                    <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                                    <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                                    <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                                                    <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                                    <option value="Inconnu" {{ old('blood_group') == 'Inconnu' ? 'selected' : '' }}>Inconnu</option>
                                                </select>
                                                @error('blood_group')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="verticalnav-activity-input">Activité Physique</label>
                                                <select class="form-select" required name="activity" >
                                                    <option value=""></option>
                                                        <option value="regular" {{ old('activity') == 'regular' ? 'selected' : '' }}>Régulière</option>
                                                        <option value="occasional" {{ old('activity') == 'occasional' ? 'selected' : '' }}>Occasionnelle</option>
                                                        <option value="none" {{ old('activity') == 'none' ? 'selected' : '' }}>Aucune</option>
                                                </select>
                                                @error('activity')
                                                <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-9">
                                            <label for="verticalnav-feeding-input">Alimentation</label>
                                            <div class="mb-3">
                                                
                                                <div class="form-check form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="formCheckcolor1" name="feeding[]" value="breastfeeding"
                                                    {{ (is_array(old('feeding')) && in_array('breastfeeding', old('feeding'))) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="formCheckcolor1">
                                                        Allaitement maternel
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="formCheckcolor2" name="feeding[]" value="formula"
                                                    {{ (is_array(old('feeding')) && in_array('formula', old('feeding'))) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="formCheckcolor2">
                                                        Lait infantile
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-primary mb-3">
                                                    <input class="form-check-input" type="checkbox" id="formCheckcolor3" name="feeding[]" value="diversified"
                                                    {{ (is_array(old('feeding')) && in_array('diversified', old('feeding'))) ? 'checked' : '' }}>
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
                                                    <input class="form-check-input" type="radio" name="school"  id="schoolRadio1" value="0" {{ old('school') == '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="schoolRadio1">Non</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"  type="radio" name="school" id="schoolRadio2" value="1" {{ old('school') == '1' ? 'checked' : '' }}>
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
                                                    <option value="Préscolaire 1" {{ old('nSchool') == 'Préscolaire 1' ? 'selected' : '' }}>Préscolaire 1</option>
                                                    <option value="Préscolaire 2" {{ old('nSchool') == 'Préscolaire 2' ? 'selected' : '' }}>Préscolaire 2</option>
                                                    <option value="Préscolaire 3" {{ old('nSchool') == 'Préscolaire 3' ? 'selected' : '' }}>Préscolaire 3</option>
                                                    <option value="1ère Année" {{ old('nSchool') == '1ère Année' ? 'selected' : '' }}>1ère Année</option>
                                                    <option value="2ème Année" {{ old('nSchool') == '2ème Année' ? 'selected' : '' }}>2ème Année</option>
                                                    <option value="3ème Année" {{ old('nSchool') == '3ème Année' ? 'selected' : '' }}>3ème Année</option>
                                                    <option value="4ème Année" {{ old('nSchool') == '4ème Année' ? 'selected' : '' }}>4ème Année</option>
                                                    <option value="5ème Année" {{ old('nSchool') == '5ème Année' ? 'selected' : '' }}>5ème Année</option>
                                                    <option value="6ème Année" {{ old('nSchool') == '6ème Année' ? 'selected' : '' }}>6ème Année</option>
                                                    <option value="7ème Année" {{ old('nSchool') == '7ème Année' ? 'selected' : '' }}>7ème Année</option>
                                                    <option value="8ème Année" {{ old('nSchool') == '8ème Année' ? 'selected' : '' }}>8ème Année</option>
                                                    <option value="9ème Année" {{ old('nSchool') == '9ème Année' ? 'selected' : '' }}>9ème Année</option>
                                                </select>
                                                @error('nSchool')
                                                    <div class="text-danger">{{$message}}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-lg-12">
                                            <div class="text-end mb-4">
                                                <button type="submit" class="btn btn-primary">Enregistrer l'enfant</button>
                                            </div>
                                        </div>
                                    </div>
                                    
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
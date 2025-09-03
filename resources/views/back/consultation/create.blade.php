@extends('back.app')
@section('title','Clinique|Pre-Consultation')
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
                                        
                               <form action=""
                                    method="POST" enctype="multipart/form-data">
                                     @csrf
                                    
                                     <div id="basic-example">
                                            <!-- Seller Details -->
                                            
                                            <h3>Infos Enfant</h3>
                                           
                                            <section>

                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-firstname-input">Nom de l'enfant</label>
                                                                <input type="text" class="form-control"
                                                                 id="basicpill-firstname-input" 
                                                                 name="nom" required placeholder="JOSEPH">
                                                                <input type="hidden" class="form-control"  id="basicpill-firstname-input" name="isActive">
                                                                @error('nom')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-lastname-input">Prénom de l'enfant</label>
                                                                <input type="text" class="form-control"  name="prenom"
                                                                 required id="basicpill-lastname-input" placeholder="Gerald">
                                                               <input type="hidden" class="form-control" value="{{fake()->randomNumber(5);}}" name="code" id="basicpill-lastname-input">
                                                                @error('prenom')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="basicpill-namecard-input">Adresse de l'enfant</label>
                                                                    <input type="text" class="form-control"  name="adresse"  
                                                                    required id="basicpill-namecard-input"
                                                                    placeholder="45, Rue Faustin 1er, Delmas 75">
                                                                    @error('adresse')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label>Sexe de l'enfant</label>
                                                                    <select class="form-select" required name="sexe" >
                                                                        <option value=""></option>
                                                                          <option value="M">M</option>
                                                                          <option value="F">F</option>
                                                                          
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
                                                                <label for="basicpill-phoneno-input">Date de naissance de l'enfant</label>
                                                                <input type="date" class="form-control" id="basicpill-phoneno-input" 
                                                                required  name="date_naiss">
                                                                @error('date_naiss')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-email-input">Nom des parents ou tuteurs de l'enfant</label>
                                                                <input type="text" class="form-control" 
                                                                required id="basicpill-email-input"  
                                                               
                                                                name="tuteur" placeholder="Andre Louis">
                                                                @error('tuteur')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-phoneno-input">Téléphone des parents</label>
                                                                <input type="text" class="form-control" required id="basicpill-phoneno-input" 
                                                                 
                                                                 name="tel_parent" placeholder="+(509) 4567 9098">
                                                                @error('tel_parent')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-email-input">Symptômes actuels</label>
                                                                <input type="text" class="form-control" required id="basicpill-email-input"
                                                                name="symptome" placeholder="Ex: Fievre">
                                                                @error('symptome')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-phoneno-input">Date d’apparition des symptômes</label>
                                                                <input type="text" class="form-control" required id="basicpill-phoneno-input" 
                                                                 
                                                                 name="tel_parent" placeholder="+(509) 4567 9098">
                                                                @error('tel_parent')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="mb-3">
                                                                <label for="basicpill-address-input">Raison principale de la visite</label>
                                                                <textarea id="basicpill-address-input" class="form-control" rows="2" placeholder="Ex: Raison principale de la visite"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </section>

                                            <!-- Company Document -->
                                            <h3>Antéc. Médicaux</h3>
                                            <section>
                                                
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-pancard-input">L’enfant a-t-il déjà été hospitalisé ?</label>

                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="hospitalise"  id="inlineRadio1" value="0">
                                                            <label class="form-check-label" for="inlineRadio1">Non</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                        <a href="#collapseExample" data-bs-toggle="collapse">
                                                            <input class="form-check-input"  type="radio" name="hospitalise" id="inlineRadio2" value="1"></a>
                                                            <label  class="form-check-label" for="inlineRadio2">Oui</label>
                                                        </div>  
                                                            </div>
                                                        </div>
                                                        
                                                      
                                                        <div class="collapse" id="collapseExample">
                                                    <div class="pt-4">
                                                        <div class="row g-3">
                                                            <div class="col-xxl-4 col-lg-6">
                                                                <div>
                                                                    <label for="experience" class="form-label">Experience</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                                                    <label class="form-check-label" for="inlineCheckbox1">All</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option1">
                                                                    <label class="form-check-label" for="inlineCheckbox2">Fresher</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="option2">
                                                                    <label class="form-check-label" for="inlineCheckbox3">1-2</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox4" value="option2">
                                                                    <label class="form-check-label" for="inlineCheckbox4">2-3</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox5" value="option3">
                                                                    <label class="form-check-label" for="inlineCheckbox5">4+</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-xxl-4 col-lg-6">
                                                                <div>
                                                                    <label for="jobType" class="form-label">Job Type</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox6" value="option3">
                                                                    <label class="form-check-label" for="inlineCheckbox6">Full Time</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox7" value="option3">
                                                                    <label class="form-check-label" for="inlineCheckbox7">Part Time</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox8" value="option3">
                                                                    <label class="form-check-label" for="inlineCheckbox8">Freelance</label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox9" value="option3">
                                                                    <label class="form-check-label" for="inlineCheckbox9">Internship</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-xxl-4 col-lg-4">
                                                                <div class="position-relative">
                                                                    <label for="qualificationInput" class="form-label">Qualification</label>
                                                                    <input type="text" class="form-control" id="qualificationInput" autocomplete="off" placeholder="Qualification">
                                                                    <i class="ri-government-line filter-icon"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                      
                                                      
                                                      
                                                        <!-- <div class="col-lg-6">
                                                        <div class="mb-3">
                                                                <label for="basicpill-phoneno-input">Lieu  de naissance</label>
                                                                <input type="text" class="form-control" id="basicpill-phoneno-input" 
                                                                value="{{ isset($frontline)? old('lieu_naiss', $frontline->lieu_naiss): old('lieu_naiss')}}"
                                                                required name="lieu_naiss" placeholder="Ex:Ennery">
                                                                @error('lieu_naiss')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                    </div>-->
                                                    <div class="row">
                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-cstno-input">Departement de naissance</label>
                                                                <select class="form-select" required name="dep_naiss" >
                                                                <option value="{{isset($frontline)? old('dep_naiss', $frontline->dep_naiss): old('dep_naiss')}}"> {{isset($frontline)? old('dep_naiss', $frontline->dep_naiss): old('dep_naiss')}} </option>
                                                                          <option value="Nord">Nord</option>
                                                                          <option value="Nord-Est">Nord-Est</option>
                                                                          <option value="Nord-Ouest">Nord-Ouest</option>
                                                                          <option value="Artibonite">Artibonite</option>
                                                                          <option value="Ouest">Ouest</option>
                                                                          <option value="Centre">Centre</option>
                                                                          <option value="Nippes">Nippes</option>
                                                                          <option value="Sud">Sud</option>
                                                                          <option value="Sud-Est">Sud-Est</option>
                                                                          <option value="Grande-Anse">Grande-Anse</option>
                                                                    </select>
                                                                @error('dep_naiss')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <div class="mb-3">
                                                                <label for="basicpill-servicetax-input">Groupe Sanguin</label>
                                                                <select class="form-select" required name="gs" >
                                                                <option value="{{isset($frontline)? old('gs', $frontline->gs): old('gs')}}"> {{isset($frontline)? old('gs', $frontline->gs): old('gs')}} </option>
                                                                          <option value="A+">A+</option>
                                                                          <option value="B+">B+</option>
                                                                          <option value="A-">A-</option>
                                                                          <option value="B-">B-</option>
                                                                          <option value="O-">O-</option>
                                                                          <option value="O-">O+</option>
                                                                          <option value="Autre">Autre</option>
                                                                    </select>
                                                                @error('gs')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                   
                                                    
                                            </section>

                                            <!-- Bank Details -->
                                            <h3>Formation profs</h3>
                                            <section>
                                                <div>
                                                   
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="basicpill-namecard-input">Formation académique
                                                                    </label>
                                                                    <select class="form-select" required name="academique" >
                                                                    <option value="{{isset($frontline)? old('academique', $frontline->academique): old('academique')}}"> {{isset($frontline)? old('sexe', $frontline->academique): old('academique')}} </option>
                                                                          <option value="Licence">Licence</option>
                                                                          <option value="Maîtrise">Maîtrise</option>
                                                                          <option value="Diplôme Bacc II">Diplôme Bacc II</option>
                                                                          <option value="Diplôme Bacc I">Diplôme Bacc I</option>
                                                                          <option value="Doctorat">Doctorat</option>
                                                                         
                                                                          <option value="Autre">Autre</option>
                                                                    </select>
                                                                    @error('academique')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="basicpill-namecard-input">Activités</label>
                                                                    <input type="text" name="activite" required 
                                                                    value="{{ isset($frontline)? old('activite', $frontline->activite): old('activite')}}"
                                                                     class="form-control" id="basicpill-namecard-input" placeholder="Ex: médecin généraliste">
                                                                    @error('fonction')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="basicpill-cardno-input">Ville d'affectation</label>
                                                                    <input type="text" class="form-control" required 
                                                                   value="{{ isset($frontline)? old('ville_affectation', $frontline->ville_affectation): old('ville_affectation')}}"
                                                                    name="ville_affectation" id="basicpill-cardno-input"  placeholder="Ex: Hinche">
                                                                    @error('ville_affectation')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                                </div>
                                                            </div>

                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label>Département</label>
                                                                    <select class="form-select" name="dep_affectation" required value="{{old('dep_affectation')}}">
                                                                    <option value="{{isset($frontline)? old('dep_affectation', $frontline->dep_affectation): old('dep_affectation')}}"> {{isset($frontline)? old('dep_affectation', $frontline->dep_affectation): old('dep_affectation')}} </option>
                                                                          <option value="Ouest">Ouest</option>
                                                                          <option value="Sud">Sud</option>
                                                                          <option value="Sud-Est">Sud-Est</option>
                                                                          <option value="Nippes">Nippes</option>
                                                                          <option value="Ouest">Grande-Anse</option>
                                                                          <option value="Sud">Centre</option>
                                                                          <option value="Sud-Est">Nord</option>
                                                                          <option value="Nippes">Nord-Est</option>
                                                                          <option value="Nippes">Nord-Oest</option>
                                                                          <option value="Nippes">Artibonite</option>
                                                                    </select>
                                                                    @error('dep_affectation')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="basicpill-expiration-input">Cohorte</label>
                                                                    <input type="number" disabled
                                                                    value="{{ isset($frontline)? old('cohorte', $frontline->cohorte): old('cohorte')}}" 
                                                                    class="form-control" id="basicpill-expiration-input" placeholder="Ex: 1">
                                                                    <input type="hidden" name="cohorte"
                                                                    value="{{ isset($frontline)? old('cohorte', $frontline->cohorte): old('cohorte')}}" >
                                                                    @error('cohorte')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="mb-3">
                                                                    <label for="basicpill-expiration-input">Niveau</label>
                                                                    <select class="form-select" disabled required >
                                                                    <option value="{{isset($frontline)? old('niveau', $frontline->niveau): old('niveau')}}"> {{isset($frontline)? old('niveau', $frontline->niveau): old('niveau')}} </option>
                                                                          <option value="Frontline">Frontline</option>
                                                                          <option value="Intermediaire">Intermediaire</option>
                                                                          <option value="Avancé">Avancé</option>
                                                                    </select>
                                                                    @error('niveau')
                                                                    <div class="text-danger">{{$message}}</div>
                                                                @enderror
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="niveau"
                                                                    value="{{ isset($frontline)? old('niveau', $frontline->niveau): old('niveau')}}" >
                                                                    <input type="hidden" name="slug"
                                                                    value="{{ isset($frontline)? old('slug', $frontline->code): old('code')}}" >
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
                                                                <input type="submit" class="btn btn-success waves-effect btn-label waves-light"  value="S'enregistrer">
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
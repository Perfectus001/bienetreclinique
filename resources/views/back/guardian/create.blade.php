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
                    <form action="{{route('personnel.guardian.store')}}" method="post">
                    @csrf
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label for="name" class="form-label">Votre nom</label>
                            <input type="text" class="form-control" id="name" value="{{old('name')}}" name="name" placeholder="votre nom" required>  
                            @error('name')
                            <p class="text-red-500 mt-2">{{$message}}</p>
                            @enderror
                            <div class="invalid-feedback">
                                Votre nom
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nif_ninu" class="form-label">NIF|NINU</label>
                            <input type="text" class="form-control" id="nif_ninu" value="{{old('nif_ninu')}}" name="nif_ninu" placeholder="NIF ou NINU" required>  
                            @error('nif_ninu')
                            <p class="text-red-500 mt-2">{{$message}}</p>
                            @enderror
                            <div class="invalid-feedback">
                                Votre nom
                            </div>        
                        </div>

                        <div class="mb-3">
                            <label for="useremail" class="form-label">Téléphone</label>
                            <input type="text" class="form-control" id="phone" value="{{old('phone')}}" name="phone" placeholder="Tel" required>  
                            @error('phone')
                            <p class="text-red-500 mt-2">{{$message}}</p>
                            @enderror
                            <div class="invalid-feedback">
                                Votre nom
                            </div>        
                        </div>

                        <div class="mb-3">
                            <label for="useremail" class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{old('email')}}" name="email" id="useremail" placeholder="Email ou Téléphone" required>  
                            @error('email')
                            <p class="text-red-500 mt-2">{{$message}}</p>
                            @enderror
                            <div class="invalid-feedback">
                                Votre email
                            </div>        
                        </div>

                        <div class="mb-3">
                            <label for="useremail" class="form-label">Adresse</label>
                            <input type="text" class="form-control" id="address" value="{{old('address')}}" name="address" placeholder="votre adresse" required>  
                            @error('address')
                            <p class="text-red-500 mt-2">{{$message}}</p>
                            @enderror
                            <div class="invalid-feedback">
                                Votre adresse
                            </div>        
                        </div>

                        <div class="mb-3">
                            <label for="userpassword" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="userpassword" value="{{old('password')}}" name="password" placeholder="Mot de passe" required>
                            @error('password')
                            <p class="text-red-500 mt-2">{{$message}}</p>
                            @enderror
                            <div class="invalid-feedback">
                                Mot de passe
                            </div>       
                        </div>

                        <div class="mb-3">
                            <label for="userpassword" class="form-label">Confirmation de Mot de passe</label>
                            <input type="password" class="form-control" id="userpassword" value="{{old('password_confirmation')}}" name="password_confirmation" placeholder="Mot de passe" required>
                            <input type="hidden" name="role" value="employé">
                            <input type="hidden" name="isActive" value="1">
                            @error('password_confirmation')
                            <p class="text-red-500 mt-2">{{$message}}</p>
                            @enderror
                            <div class="invalid-feedback">
                                Mot de passe
                            </div>       
                        </div>

                        <div class="mt-4 d-grid">
                            <button class="btn btn-primary waves-effect waves-light" type="submit">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
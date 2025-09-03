@extends('auth.auth-layout')
@section('title',"Page d'inscription")
@section('auth_form')
<form class="needs-validation" novalidate action="{{route('register')}}" method="post">
    @csrf

<div class="mb-3">
                    <label for="useremail" class="form-label">Votre nom</label>
                    <input type="text" class="form-control" id="name" value="{{old('name')}}" name="name" placeholder="votre nom" required>  
                    @error('name')
                    <p class="text-red-500 mt-2">{{$message}}</p>
                    @enderror
                    <div class="invalid-feedback">
                        Votre nom
                    </div>        
                </div>
                
                <div class="mb-3">
                    <label for="useremail" class="form-label">Email ou Téléphone</label>
                    <input type="email" class="form-control" value="{{old('email')}}" name="email" id="useremail" placeholder="Email ou Téléphone" required>  
                    @error('email')
                    <p class="text-red-500 mt-2">{{$message}}</p>
                    @enderror
                    <div class="invalid-feedback">
                        Votre email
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
                    <button class="btn btn-primary waves-effect waves-light" type="submit">S'enregistrer</button>
                </div>

                

            </form>

            <div class="mt-5 text-center">
                <p>Avez-vous deja un compte? alors  <a href="{{route('login')}}" class="fw-medium text-primary">connectez-vous</a> </p>
            </div>
@endsection
@extends('auth.auth-layout')
@section('title',"Page de connexion")
@section('auth_form')

<form class="needs-validation" novalidate action="{{route('login')}}" method="post">
    @csrf

        
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Email</label>
                                            <input type="email" class="form-control" value="{{old('email')}}" name="email" id="username" placeholder="Ex: nom.prenom@dns.com">
                                            @error('email')
                                        <p class="text-red-500 mt-2">{{$message}}</p>
                                        @enderror
                                        </div>
                
                                        <div class="mb-3">
                                            <label class="form-label">Mot de passe</label>
                                            <div class="input-group auth-pass-inputgroup">
                                                <input type="password" class="form-control" value="{{old('password')}}" name="password" placeholder="************" aria-label="Password" aria-describedby="password-addon">
                                                @error('password')
                                                <p class="text-red-500 mt-2">{{$message}}</p>
                                                @enderror
                                                <button class="btn btn-light " type="button" id="password-addon"><i class="mdi mdi-eye-outline"></i></button>
                                            </div>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remember-check">
                                            <label class="form-check-label" for="remember-check">
                                                Souviens-moi
                                            </label>
                                        </div>
                                        
                                        <div class="mt-3 d-grid">
                                        <button class="btn btn-primary waves-effect waves-light" type="submit">Se connecter</button>
                                        </div>
                                        <div class="mt-4 text-center">
                                        <p>Vous n'avez pas de compte? alors  <a href="{{route('register')}}" class="fw-medium text-primary">inscrivez-vous</a> </p>
                                        </div>
                            <div class="mt-5 text-center">
                            
                            <a href="{{ route('password.request') }}" class="text-muted"><i class="mdi mdi-lock me-1"></i> Mo te passe oublié?</a>    
                        </div>
                        </div>
                                    </form>
                            
            
@endsection
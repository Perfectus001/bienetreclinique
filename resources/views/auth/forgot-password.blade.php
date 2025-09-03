@extends('auth.auth-layout')
@section('title',"Page d'inscription")
@section('auth_form')
<div class="my-auto">
                                        
                                        <div>
                                            <h5 class="text-primary"> Réinitialiser le mot de passe</h5>
                                        
                                        </div>
            
                                        <div class="mt-4">
                                            <div class="alert alert-success text-center mb-4" role="alert">
                                            Entrez votre Email et les instructions vous seront envoyées !
                                            </div>
                                            @if(session('status'))
                                                <div class="alert alert-success">{{session('satus')}}</div>
                                            @endif
                                            <form action="{{route('password.request')}}" method="POST">
                                                @csrf
                                                <div class="mb-3">
                                                    <label for="useremail" class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email" value="{{old('email')}}" id="useremail" placeholder="Enter email">
                                                </div>
                            
                                                <div class="text-end">
                                                    <button class="btn btn-primary w-md waves-effect waves-light" type="submit">Réinitialiser</button>
                                                </div>

                                            </form>
                                            <div class="mt-5 text-center">
                                                <p> <a href="{{route('login')}}" class="fw-medium text-primary"> Connectez-vous ici</a> </p>
                                            </div>
                                        </div>
                                    </div>

@endsection
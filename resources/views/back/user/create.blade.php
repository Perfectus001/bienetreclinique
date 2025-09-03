@extends('back.app')
@section('title','ROSEAU| UTILISATEUR')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Ajouter un utilisateur</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">ROSEAU</a></li>
                                            <li class="breadcrumb-item active">Utilisateur</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>


@endsection
@section('dashboard-content')
<form id="createproject-form" action="{{ isset($user) ? route('user.update',$user) : route('user.store') }}" method="POST" autocomplete="off" class="needs-validation" novalidate>
                   @csrf   
                   @if(isset($user))
                   @method('PUT')
                   @endif
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-body">  
                                            
                                            <div class="mb-3">
                                                <label for="projectname-input" class="form-label">Nom</label>
                                                
                                                <input id="projectname-input" value="{{ isset($user)? old('name', $user->name): old('name')}}" name="name" type="text" class="form-control" placeholder="Nom complet de l'utilisateur" required>
                                           
                                                @error('name')
                                                <p class="text-reed-500 mt-2">{{$message}} </p>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="projectname-input" class="form-label">Email</label>
                                                
                                                <input id="projectname-input" value="{{ isset($user)? old('email', $user->email): old('email')}}" name="email" type="email" class="form-control" placeholder="email de l'utilisateur" required>
                                                @error('email')
                                                <p class="text-reed-500 mt-2">{{$message}} </p>
                                                @enderror
                                            </div>

                                            <div class="controls mb-4">
                                                        <label class="text-muted">Activation du compte</label>
                                                        
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="radio" name="isActive" id="toast-type-radio1" @if(isset($user)) @checked($user->isActive==1) @else checked @endif value="1">
                                                            <label class="form-check-label" for="toast-type-radio1">
                                                                Oui
                                                            </label>
                                                        </div>

                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="radio" name="isActive" id="toast-type-radio2" @if(isset($user)) @checked($user->isActive==0) @endif value="0">
                                                            <label class="form-check-label" for="toast-type-radio2">
                                                                Non
                                                            </label>
                                                        </div>

                
                                                    </div>
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                    <!-- end card -->
                                    
                                </div>
                                <!-- end col -->
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title mb-3">Role de l'utilisateur</h5>

                                            <div class="mb-3">
                                                <label class="form-label" for="project-status-input">Type de role</label>
                                                 <select class="form-select" id="project-visibility-input" name="role" required>
                                                <option @if(isset($user)) @selected($user->role) @endif  value="{{ isset($user)? old('role', $user->role): old('role')}}">{{ isset($user)? old('role', $user->role): old('role')}}</option>
                                                    <option value="admin">admin</option>
                                                    <option value="employé">employé</option>
                                                    
                                                </select>
                                                @error('role')
                                                <p class="text-reed-500 mt-2">{{$message}} </p>
                                                @enderror
                                            </div>

                                           
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                    <!-- end card -->

                                    <!-- end card -->
                                </div>
                                <!-- end col -->

                                <div class="col-lg-8">
                                    <div class="text-end mb-4">
                                        <button type="submit" class="btn btn-primary"> @if(isset($user)) Modifier @else Sauvegarder @endif</button>
                                    </div>
                                </div>
                            </div>
                            <!-- end row -->
                        </form>
@endsection
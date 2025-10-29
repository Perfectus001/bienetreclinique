@extends('back.app')
@section('title',"Dashboard| Profile")
@section('dashboard-header')
<div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Informations Personnelles</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Editer</a></li>
                                            <li class="breadcrumb-item active">Profile</li>
                                        </ol>
                                    </div>

                                </div>    
                              
@endsection

@section('dashboard-content')

@section('dashboard-content')
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        {{-- Formulaire Profil --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Informations du profil</h5>
                    
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        {{-- Nom --}}
                        <div class="mb-3">
                            <label for="name-input" class="form-label">
                                {{ $guard === 'guardian' ? 'Nom complet' : 'Nom utilisateur' }}
                            </label>
                            <input id="name-input" 
                                   type="text" 
                                   name="{{ $guard === 'guardian' ? 'full_name' : 'name' }}"
                                   class="form-control @error($guard === 'guardian' ? 'full_name' : 'name') is-invalid @enderror" 
                                   value="{{ old($guard === 'guardian' ? 'full_name' : 'name', $guard === 'guardian' ? $user->full_name : $user->name) }}" 
                                   required>
                            @error($guard === 'guardian' ? 'full_name' : 'name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email-input" class="form-label">Email</label>
                            <input id="email-input" 
                                   type="email" 
                                   name="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Photo de profil --}}
                        <div class="mb-3">
                            <label class="form-label">Photo de profil</label>
                            <div class="text-center">
                                <div class="position-relative d-inline-block">
                                    <div class="position-absolute bottom-0 end-0">
                                        <label for="project-image-input" class="mb-0" data-bs-toggle="tooltip" data-bs-placement="right" title="Sélectionner une image">
                                            <div class="avatar-xs">
                                                <div class="avatar-title bg-light border rounded-circle text-muted cursor-pointer shadow font-size-16">
                                                    <i class='bx bxs-image-alt'></i>
                                                </div>
                                            </div>
                                        </label>
                                        <input class="form-control d-none" 
                                               id="project-image-input" 
                                               type="file" 
                                               name="image" 
                                               accept="image/png, image/gif, image/jpeg"
                                               onchange="previewImage(event)">
                                    </div>
                                    <div class="avatar-lg">
                                        <div class="avatar-title bg-light rounded-circle">
                                            <img src="{{ $user->image 
                                                    ? asset('back_auth/assets/profile/' . $user->image) 
                                                    : 'https://ui-avatars.com/api/?name=' . urlencode($guard === 'guardian' ? $user->full_name : $user->name) . '&size=128' }}" 
                                                 id="projectlogo-img" 
                                                 class="avatar-md h-auto rounded-circle" 
                                                 alt="Profile" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @error('image')
                                <div class="text-danger text-center mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i> Modifier les informations
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

                {{-- Formulaire Mot de passe --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Modifier le mot de passe</h5>
                    
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Ancien mot de passe --}}
                        <div class="mb-3">
                            <label class="form-label" for="current-password">Ancien mot de passe</label>
                            <input type="password" 
                                   id="current-password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   placeholder="Ancien mot de passe" 
                                   name="current_password" 
                                   required />
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nouveau mot de passe --}}
                        <div class="mb-3">
                            <label class="form-label" for="password">Nouveau mot de passe</label>
                            <input type="password" 
                                   id="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Nouveau mot de passe" 
                                   name="password" 
                                   required />
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Confirmation --}}
                        <div class="mb-3">
                            <label class="form-label" for="password-confirmation">Confirmer le mot de passe</label>
                            <input type="password" 
                                   id="password-confirmation" 
                                   class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   placeholder="Confirmez votre mot de passe" 
                                   name="password_confirmation" 
                                   required />
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-secondary">
                                <i class="bx bx-lock me-1"></i> Modifier le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Script pour prévisualiser l'image --}}
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('projectlogo-img');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
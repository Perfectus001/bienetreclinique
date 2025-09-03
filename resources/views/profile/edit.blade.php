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

@if(session('status'))
    <div class="alert alert-success">{{session('status')}}</div> 
 @endif
<form action="{{route('profile.update')}}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
                            
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-body">  
                                            <input type="hidden" class="form-control" id="formAction" name="formAction" value="add">
                                            <input type="hidden" class="form-control" id="project-id-input">
                                            <div class="mb-3">
                                                <label for="projectname-input" class="form-label">Nom utilisateur</label>
                                                
                                                <input id="projectname-input"  type="text" name="name" class="form-control" value="{{ \Illuminate\Support\Facades\Auth::user()->name}}" required>
                                               
                                            </div>
                                            <div class="mb-3">
                                                <label for="projectname-input" class="form-label">Email utilisateur</label>
                                                
                                                <input id="projectname-input" type="email" name="email" class="form-control" value="{{ \Illuminate\Support\Facades\Auth::user()->email}}" required>
                                               
                                            </div>
                                           
                                           
                                            <div class="mb-3">
                                                <label class="form-label">Photo de profile</label>
                                               
                                               <div class="text-center">
                                                    <div class="position-relative d-inline-block">
                                                        <div class="position-absolute bottom-0 end-0">
                                                            <label for="project-image-input" class="mb-0" data-bs-toggle="tooltip" data-bs-placement="right" title="Select Image">
                                                                <div class="avatar-xs">
                                                                    <div class="avatar-title bg-light border rounded-circle text-muted cursor-pointer shadow font-size-16">
                                                                        <i class='bx bxs-image-alt'></i>
                                                                    </div>
                                                                </div>
                                                            </label>
                                                            <input class="form-control d-none" value="" id="project-image-input" type="file" name="image" accept="image/png, image/gif, image/jpeg">
                                                        </div>
                                                        <div class="avatar-lg">
                                                            <div class="avatar-title bg-light rounded-circle">
                                                                <img src="" id="projectlogo-img" class="avatar-md h-auto rounded-circle" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                           
                                            <div class="col-lg-8">
                                    <div class="text-end mb-4">
                                        <button type="submit" class="btn btn-primary">Modifier les infos</button>
                                    </div>
                                </div>
                                           
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                    
</form>
<form action="{{route('password.update')}}" method="post">
                              @csrf   
                              @method('PUT')   
                                </div>
                                <!-- end col -->
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                        <h5 class="card-title mb-3">Mot de passe</h5>
                                            <div class="mb-3">
                                                <label class="form-label" for="project-status-input">Ancien Mot de passe</label>
                                                <input type="password" id="duedate-input" class="form-control" placeholder="Ancien mot de passe"  name="current_password"  />  
                                                @error('current_password')
                                                <p class="text-red-500 mt-2">{{$message}}</p>
                                                @enderror
                                            </div>

                                           
                                            <div class="mb-3">
                                                <label class="form-label" for="project-status-input">Nouveau mot de passe</label>
                                                <input type="password" id="duedate-input" class="form-control" placeholder="Nouveau mot de passe"  name="password"  />  
                                                @error('password')
                                                <p class="text-red-500 mt-2">{{$message}}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label class="form-label" for="project-visibility-input">Confirmation de votre mot de passe</label> 
                                                <input type="password" id="duedate-input" class="form-control" placeholder="Confirmez votre mot de passe" name="password_confirmation" />
                                                @error('password_confirmation')
                                                <p class="text-red-500 mt-2">{{$message}}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                    <div class="text-end mb-4">
                                        <button type="submit" class="btn btn-secondary">Modifier le mot de passe</button>
                                    </div>
                                </div>
                            </div>
                                    </div>
                                    <!-- end card -->

                                   
                                    <!-- end card -->
                                </div>
                                <!-- end col -->

                               
                            <!-- end row -->
                        </form>
@endsection
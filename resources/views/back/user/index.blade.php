@extends('back.app')
@section('title','ROSEAU| Liste Utlisateur')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">LA LISTE DES UTILISATEURS</h4>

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
 <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">



                                        <div class="mt-4">
                                            <div class="table-responsive">
                                                <table id="datatable" class="table table-hover dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                 
                                                                <th>Id</th>
                                                                <th>Client</th>
                                                                <th>Email</th>
                                                                <th>Role</th>
                                                                <th>Date</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                        </tr>
                                                    </thead>
                
                                                    <tbody>
                                                        @foreach($users as $user)
                                                            <tr>
                                                                <td>00-{{$user->id}}</td>
                                                                <td>{{$user->name}}</td>
                                                                <td>{{$user->email}}</td>
                                                                <td>{{$user->role}}</td>
                                                                 <td>{{$user->created_at}}</td>
                                                                <td>
                                                                    @if ($user->isActive==1)
                                                                    <span class="badge badge-pill bg-success inv-badge">
                                                                         Actif(ve)
                                                                    </span>
                                                                    @else
                                                                    <span class="badge badge-pill bg-danger inv-badge">
                                                                         Passif(ve)
                                                                    </span>
                                                                    @endif
                                                                </td>
                                                                  
                                                                <td>
                                                <div class="dropdown dropdown-action">
                                                    <a href="" class="btn btn waves-light waves-effect" data-bs-toggle="dropdown" aria-expanded="false"> 
                                                     <i class="mdi mdi-dots-vertical ms-2"></i>
                                                     </a>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"href="{{ route('user.edit', $user) }}"> <i class="bx bx-edit-alt"></i> Modifier</a>
                                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete_asset">
                                                    <form action="{{ route('user.destroy', $user) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-primary waves-effect waves-light" onclick="myFunction()">
                                                            <i class="fas fa-trash-alt m-r-5"></i> Supprimer
                                                        </button>
                                                    </form>

                                                </a>
                                                   
                                                </div>
                                            </div>
                                            </td>
                                                            </tr>
                                                            @endforeach
                                                            </tbody>
                                                </table>
                                            </div>
    
                                        </div>

                                        </div>
                                        </div>
                                        </div>
                                        </div>

                                         <script>
function myFunction() {
  var txt;
  if (confirm("Voulez-vous vraiment supprimer ce client?")) {
    txt = "You pressed OK!";
  } else {
    txt = "You pressed Cancel!";
  }
  document.getElementById("demo").innerHTML = txt;
}
</script>
@endsection
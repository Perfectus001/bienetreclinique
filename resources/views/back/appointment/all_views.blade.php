@extends('back.app')
@section('title','Appointment| Liste demande')
@section('dashboard-header')
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Mes notifications</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pure Bien-Etre Clinique</a></li>
                                            <li class="breadcrumb-item active">Messages</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>

@endsection

@section('dashboard-content')

<h4>Notifications</h4>

@if($notifications->isEmpty())
    <p>Aucune notification.</p>
@else
    <ul class="list-group">
        @foreach($notifications as $notification)
            <li class="list-group-item {{ $notification->read_at ? '' : 'fw-bold' }}">
                {{ $notification->data['message'] ?? 'Nouvelle notification' }}
                <small class="text-muted d-block">{{ $notification->created_at->diffForHumans() }}</small>
                
                @if(!$notification->read_at)
                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-primary">Marquer comme lu</button>
                    </form>
                @endif
                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn p-0 border-0 bg-transparent" title="Supprimer">
                        <i class="bx bxs-trash"></i>
                    </button>
                </form>
            </li>
        @endforeach
    </ul>
@endif

@endsection
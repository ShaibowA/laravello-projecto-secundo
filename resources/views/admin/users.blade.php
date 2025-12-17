@extends('layouts.app')

@section('content')
<h1 class="mb-4">Liste des utilisateurs</h1>

@foreach($users as $user)
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>{{ $user->name }}</strong> <span class="text-muted">({{ $user->email }})</span>
        @if($user->id !== session('user_id'))
            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" 
                        onclick="return confirm('Supprimer {{ $user->name }} ?')">
                    Supprimer
                </button>
            </form>
        @endif
    </div>
    <div class="card-body">
        @if($user->contacts->count() > 0)
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user->contacts as $contact)
                    <tr>
                        <td>{{ $contact->nom }}</td>
                        <td>{{ $contact->telephone }}</td>
                        <td>{{ $contact->email }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted mb-0">Aucun contact</p>
        @endif
    </div>
</div>
@endforeach

@endsection
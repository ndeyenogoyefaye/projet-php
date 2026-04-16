@extends('layouts.app')

@section('content')
<h2>🚴 Gestion des Livreurs</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($livreurs as $livreur)
        <tr>
            <td>{{ $livreur->id }}</td>
            <td>{{ $livreur->name }}</td>
            <td>{{ $livreur->email }}</td>
            <td>
                <form action="{{ route('admin.livreurs.supprimer', $livreur->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce livreur ?')">🗑 Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted">Aucun livreur.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
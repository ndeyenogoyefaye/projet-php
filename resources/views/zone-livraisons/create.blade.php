@extends('layouts.app')

@section('content')
<h2>Ajouter une Zone de Livraison</h2>

<form action="{{ route('zone-livraisons.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Nom</label>
        <input type="text" name="nom" class="form-control" required></div>
    <div class="mb-3"><label>Nom Zone</label>
        <input type="text" name="nomZone" class="form-control" required></div>
    <div class="mb-3"><label>Taxe de Livraison</label>
        <input type="number" name="taxeLivraison" class="form-control" required></div>
    <div class="mb-3"><label>Délai Estimé (minutes)</label>
        <input type="number" name="delaiEstime" class="form-control" required></div>
    <div class="mb-3"><label>Coordonnées</label>
        <input type="text" name="coordonnees" class="form-control" required></div>
    <button type="submit" class="btn btn-danger">Enregistrer</button>
    <a href="{{ route('zone-livraisons.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
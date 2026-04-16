@extends('layouts.app')

@section('content')
<h2>Modifier une Zone de Livraison</h2>

<form action="{{ route('zone-livraisons.update', $zoneLivraison->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nom</label>
        <input type="text" name="nom" class="form-control" value="{{ $zoneLivraison->nom }}" required></div>
    <div class="mb-3"><label>Nom Zone</label>
        <input type="text" name="nomZone" class="form-control" value="{{ $zoneLivraison->nomZone }}" required></div>
    <div class="mb-3"><label>Taxe de Livraison</label>
        <input type="number" name="taxeLivraison" class="form-control" value="{{ $zoneLivraison->taxeLivraison }}" required></div>
    <div class="mb-3"><label>Délai Estimé (minutes)</label>
        <input type="number" name="delaiEstime" class="form-control" value="{{ $zoneLivraison->delaiEstime }}" required></div>
    <div class="mb-3"><label>Coordonnées</label>
        <input type="text" name="coordonnees" class="form-control" value="{{ $zoneLivraison->coordonnees }}" required></div>
    <button type="submit" class="btn btn-danger">Mettre à jour</button>
    <a href="{{ route('zone-livraisons.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
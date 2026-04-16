@extends('layouts.app')

@section('content')
<h2>Modifier une Livraison</h2>

<form action="{{ route('livraisons.update', $livraison->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>ID Suivi</label>
        <input type="number" name="idSuivi" class="form-control" value="{{ $livraison->idSuivi }}" required></div>
    <div class="mb-3"><label>Heure de Départ</label>
        <input type="datetime-local" name="heureDepart" class="form-control" value="{{ $livraison->heureDepart }}" required></div>
    <div class="mb-3"><label>Étape</label>
        <select name="etape" class="form-control" required>
            @foreach(['prise en charge','en route','livré'] as $e)
                <option value="{{ $e }}" {{ $livraison->etape == $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Livreur</label>
        <select name="livreur_id" class="form-control" required>
            @foreach($livreurs as $livreur)
                <option value="{{ $livreur->id }}" {{ $livraison->livreur_id == $livreur->id ? 'selected' : '' }}>{{ $livreur->nom }} {{ $livreur->prenom }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3"><label>Commande</label>
        <select name="commande_id" class="form-control" required>
            @foreach($commandes as $commande)
                <option value="{{ $commande->id }}" {{ $livraison->commande_id == $commande->id ? 'selected' : '' }}>Commande #{{ $commande->id }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-danger">Mettre à jour</button>
    <a href="{{ route('livraisons.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
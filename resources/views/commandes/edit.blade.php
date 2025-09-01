@extends('layouts.app')

@section('content')
<div class="card shadow-sm p-4">
    <h2 class="mb-4">Modifier la commande</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('commandes.update', $commande->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="client_name" class="form-label">Nom du client :</label>
            <input type="text" name="client_name" id="client_name" value="{{ old('client_name', $commande->client_name) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="produit" class="form-label">Produit :</label>
            <input type="text" name="produit" id="produit" value="{{ old('produit', $commande->produit) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité :</label>
            <input type="number" name="quantite" id="quantite" value="{{ old('quantite', $commande->quantite) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix :</label>
            <input type="text" name="prix" id="prix" value="{{ old('prix', $commande->prix) }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Modifier</button>
        <a href="{{ route('commandes.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </form>
</div>
@endsection

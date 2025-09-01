@extends('layouts.app')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h2>Ajouter une commande :</h2>
    </div>
    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('commandes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="client_name" class="form-label">Nom du client</label>
                <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}" class="form-control" placeholder="Entrez le nom du client">
            </div>

            <div class="mb-3">
                <label for="produit" class="form-label">Produit</label>
                <input type="text" name="produit" id="produit" value="{{ old('produit') }}" class="form-control" placeholder="Entrez le produit">
            </div>

            <div class="mb-3">
                <label for="quantite" class="form-label">Quantité</label>
                <input type="number" name="quantite" id="quantite" value="{{ old('quantite') }}" class="form-control" placeholder="Entrez la quantité">
            </div>

            <div class="mb-3">
                <label for="prix" class="form-label">Prix</label>
                <input type="text" name="prix" id="prix" value="{{ old('prix') }}" class="form-control" placeholder="Entrez le prix">
            </div>

            <button type="submit" class="btn btn-primary">Ajouter</button>
            <a href="{{ route('commandes.index') }}" class="btn btn-secondary">Retour</a>
        </form>

    </div>
</div>
@endsection

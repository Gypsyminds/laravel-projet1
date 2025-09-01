@extends('layouts.app')

@section('content')
<div class="card mt-4">
    <div class="card-header bg-primary text-white">
        <h2>Détails de la commande</h2>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Identifiant:</strong> {{ $commande->id }}</li>
            <li class="list-group-item"><strong>Client:</strong> {{ $commande->client_name }}</li>
            <li class="list-group-item"><strong>Produit:</strong> {{ $commande->produit }}</li>
            <li class="list-group-item"><strong>Quantité:</strong> {{ $commande->quantite }}</li>
            <li class="list-group-item"><strong>Prix:</strong> {{ $commande->prix }} DT</li>
        </ul>
    </div>
    <div class="card-footer">
        <a href="{{ route('commandes.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</div>
@endsection

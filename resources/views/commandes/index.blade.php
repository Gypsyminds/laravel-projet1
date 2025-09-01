@extends('layouts.app')
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste Des Commandes</h1>
<a href="{{ route('commandes.create') }}" class="btn btn-success btn-lg shadow-sm">
    <i class="bi bi-plus-circle"></i> 
</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Identifiant </th>
            <th>Client</th>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($commandes as $commande)
        <tr>
            <td>{{ $commande->id }}</td>
            <td>{{ $commande->client_name }}</td>
            <td>{{ $commande->produit }}</td>
            <td>{{ $commande->quantite }}</td>
            <td>{{ $commande->prix }} DT</td>
            <td>
<a href="{{ route('commandes.show', $commande->id) }}" class="btn btn-info btn-sm" title="Voir">
    <i class="bi bi-eye"></i>
</a>

<a href="{{ route('commandes.edit', $commande->id) }}" class="btn btn-warning btn-sm" title="Modifier">
    <i class="bi bi-pencil"></i>
</a>

                <form action="{{ route('commandes.destroy', $commande->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
<button type="submit" class="btn btn-danger btn-sm" 
        onclick="return confirm('Voulez-vous vraiment supprimer cette commande ?')" 
        title="Supprimer">
    <i class="bi bi-trash"></i>
</button>
                </form>
            </td>
        </tr>
        @endforeach
        @if($commandes->isEmpty())
        <tr>
            <td colspan="6" class="text-center">Aucune commande trouvée</td>
        </tr>
        @endif
    </tbody>
</table>
@endsection

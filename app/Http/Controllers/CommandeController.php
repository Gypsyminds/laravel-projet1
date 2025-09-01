<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $commandes = Commande::all();
        return view('commandes.index', compact('commandes'));
    }

    public function create()
    {
        return view('commandes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string',
            'produit' => 'required|string',
            'quantite' => 'required|integer',
            'prix' => 'required|numeric',
        ]);

        Commande::create($request->all());
        return redirect()->route('commandes.index')->with('success', 'Commande ajoutée avec succès.');
    }

    public function show(Commande $commande)
    {
        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande)
    {
        return view('commandes.edit', compact('commande'));
    }

    public function update(Request $request, Commande $commande)
    {
        $request->validate([
            'client_name' => 'required|string',
            'produit' => 'required|string',
            'quantite' => 'required|integer',
            'prix' => 'required|numeric',
        ]);

        $commande->update($request->all());
        return redirect()->route('commandes.index')->with('success', 'Commande mise à jour avec succès.');
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return redirect()->route('commandes.index')->with('success', 'Commande supprimée avec succès.');
    }
}

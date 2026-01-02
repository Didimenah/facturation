<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
   
    public function afficherProduits()
    {
       // $produits = Produit::all();
       $produits = Produit::paginate(5);
        return view('produits.index', compact('produits'));
    }

    public function formulaireAjoutProduit()
    {
        return view('produits.create');
    }

    public function enregistrerProduit(Request $request)
    {
        $request->validate([
            'libelle' => 'required',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        Produit::create($request->all());
        return redirect()->route('produits')->with('success', 'Produit ajouté.');
    }

    public function modifierProduit($id)
    {
        $produit = Produit::findOrFail($id);
        return view('produits.edit', compact('produit'));
    }

    public function mettreAJourProduit(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);

        $request->validate([
            'libelle' => 'required',
            'prix_unitaire' => 'required|numeric|min:0',
        ]);

        $produit->update($request->all());
        return redirect()->route('produits')->with('success', 'Produit mis à jour.');
    }

    public function supprimerProduit($id)
    {
        Produit::findOrFail($id)->delete();
        return redirect()->route('produits')->with('success', 'Produit supprimé.');
    }


}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facture;
use App\Models\Client;
use App\Models\Produit;
use PDF;
class FactureController extends Controller
{
 
    public function afficherFactures()
    {
       // $factures = Facture::with('client')->get();
       $factures = Facture::with('client')->paginate(5);
        return view('factures.index', compact('factures'));
    }

    public function formulaireAjoutFacture()
    {
        $clients = Client::all();
        $produits = Produit::all();
        return view('factures.create', compact('clients', 'produits'));
    }

    public function enregistrerFacture(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'date_facture' => 'required|date',
            'produits' => 'required|array',
            'produits.*' => 'exists:produits,id',
            'quantites' => 'required|array',
            'quantites.*' => 'required|integer|min:1',
        ]);

        $facture = Facture::create([
            'client_id' => $request->client_id,
            'date_facture' => $request->date_facture,
        ]);

        // Ajouter produits + quantités
        foreach ($request->produits as $index => $produit_id) {
            $quantite = $request->quantites[$index];
            $facture->produits()->attach($produit_id, ['quantite' => $quantite]);
        }

        return redirect()->route('factures')->with('success', 'Facture créée.');
    }

    public function afficherDetailFacture($id)
    {
        $facture = Facture::with('client', 'produits')->findOrFail($id);
        return view('factures.show', compact('facture'));
    }

    public function supprimerFacture($id)
    {
        $facture = Facture::findOrFail($id);
        $facture->produits()->detach(); // Détache les produits liés
        $facture->delete();

        return redirect()->route('factures')->with('success', 'Facture supprimée.');
    }
    public function genererPDF($id)
{
    $facture = Facture::with('client', 'produits')->findOrFail($id);
    $pdf = PDF::loadView('factures.pdf', compact('facture'));
    return $pdf->download('facture_'.$facture->id.'.pdf');
}

}

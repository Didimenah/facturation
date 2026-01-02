<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
 
    public function afficherClients()
    {
       
        $clients = Client::paginate(5); 
        return view('clients.index', compact('clients'));
    }

    public function formulaireAjoutClient()
    {
        return view('clients.create');
    }

    public function enregistrerClient(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:clients',
            'adresse' => 'required',
        ]);

        Client::create($request->all());
        return redirect()->route('clients')->with('success', 'Client ajouté.');
    }

    public function modifierClient($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }

    public function mettreAJourClient(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:clients,email,'.$client->id,
            'adresse' => 'required',
        ]);

        $client->update($request->all());
        return redirect()->route('clients')->with('success', 'Client mis à jour.');
    }

    public function supprimerClient($id)
    {
        Client::findOrFail($id)->delete();
        return redirect()->route('clients')->with('success', 'Client supprimé.');
    }


}

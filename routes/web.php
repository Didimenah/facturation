<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FactureController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Routes pour les clients
Route::get('/clients', [ClientController::class, 'afficherClients'])->name('clients');
Route::get('/clients/ajouter', [ClientController::class, 'formulaireAjoutClient'])->name('clients.ajouter');
Route::post('/clients/ajouter', [ClientController::class, 'enregistrerClient']);
Route::get('/clients/modifier/{id}', [ClientController::class, 'modifierClient'])->name('clients.modifier');
Route::post('/clients/modifier/{id}', [ClientController::class, 'mettreAJourClient']);
Route::get('/clients/supprimer/{id}', [ClientController::class, 'supprimerClient'])->name('clients.supprimer');

// Routes pour les produits
Route::get('/produits', [ProduitController::class, 'afficherProduits'])->name('produits');
Route::get('/produits/ajouter', [ProduitController::class, 'formulaireAjoutProduit'])->name('produits.ajouter');
Route::post('/produits/ajouter', [ProduitController::class, 'enregistrerProduit']);
Route::get('/produits/modifier/{id}', [ProduitController::class, 'modifierProduit'])->name('produits.modifier');
Route::post('/produits/modifier/{id}', [ProduitController::class, 'mettreAJourProduit']);
Route::get('/produits/supprimer/{id}', [ProduitController::class, 'supprimerProduit'])->name('produits.supprimer');

// Routes pour les factures
Route::get('/factures', [FactureController::class, 'afficherFactures'])->name('factures');
Route::get('/factures/ajouter', [FactureController::class, 'formulaireAjoutFacture'])->name('factures.ajouter');
Route::post('/factures/ajouter', [FactureController::class, 'enregistrerFacture']);
Route::get('/factures/{id}', [FactureController::class, 'afficherDetailFacture'])->name('factures.detail');
Route::get('/factures/supprimer/{id}', [FactureController::class, 'supprimerFacture'])->name('factures.supprimer');
Route::get('/factures/{id}/pdf', [FactureController::class, 'genererPDF'])->name('factures.pdf');
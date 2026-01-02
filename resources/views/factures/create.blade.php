@extends('layouts.app')

@section('content')
<h2 class="mb-4">Créer une facture</h2>

<form method="POST" action="{{ url('/factures/ajouter') }}">
    @csrf

    {{-- Client --}}
    <div class="mb-3">
        <label for="client_id" class="form-label fw-semibold">Client :</label>
        <select id="client_id" name="client_id" class="form-select" required>
            <option value="" disabled selected>-- Choisissez un client --</option>
            @foreach($clients as $client)
                <option value="{{ $client->id }}">{{ $client->nom }}</option>
            @endforeach
        </select>
    </div>

    {{-- Date --}}
    <div class="mb-4">
        <label for="date_facture" class="form-label fw-semibold">Date de la facture :</label>
        <input type="date" id="date_facture" name="date_facture" class="form-control" required>
    </div>

    {{-- Bloc Produits --}}
    <h4 class="mb-3">Produits</h4>

    <div id="produits">
        <div class="row g-3 align-items-center mb-2 produit-row">
            <div class="col-md-6">
                <select name="produits[]" class="form-select" required>
                    <option value="" disabled selected>-- Choisissez un produit --</option>
                    @foreach($produits as $produit)
                        <option value="{{ $produit->id }}">{{ $produit->libelle }} ({{ number_format($produit->prix_unitaire, 2, ',', ' ') }} mru)</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="quantites[]" class="form-control" placeholder="Quantité" min="1" required>
            </div>
            <div class="col-md-2 d-flex justify-content-end">
                <button type="button" class="btn btn-danger btn-remove-produit" title="Supprimer ce produit">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Bouton + Ajouter --}}
    <button type="button" id="ajouterProduit" class="btn btn-secondary mb-4">
        <i class="bi bi-plus-circle me-1"></i> Ajouter un produit
    </button>

    {{-- Soumettre --}}
    <button type="submit" class="btn btn-success btn-lg">Créer la facture</button>
</form>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ajouterBtn = document.getElementById('ajouterProduit');
    const produitsContainer = document.getElementById('produits');

    ajouterBtn.addEventListener('click', function() {
        // Cloner la dernière ligne produit
        const dernierProduit = produitsContainer.querySelector('.produit-row:last-child');
        const nouveauProduit = dernierProduit.cloneNode(true);

        // Réinitialiser les valeurs des champs dans la nouvelle ligne
        const selectProduit = nouveauProduit.querySelector('select');
        const inputQuantite = nouveauProduit.querySelector('input[type="number"]');
        selectProduit.selectedIndex = 0; // reset sélection
        inputQuantite.value = '';

        produitsContainer.appendChild(nouveauProduit);
    });

    // Délégation d'événement pour les boutons supprimer
    produitsContainer.addEventListener('click', function(e) {
        if(e.target.closest('.btn-remove-produit')) {
            const produitRow = e.target.closest('.produit-row');
            if(produitsContainer.querySelectorAll('.produit-row').length > 1) {
                produitRow.remove();
            } else {
                alert('Au moins un produit doit être présent.');
            }
        }
    });
});
</script>
@endsection
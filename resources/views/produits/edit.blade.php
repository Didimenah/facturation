@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-warning text-dark text-center fs-4 fw-bold">
                ✏ Modifier le produit
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/produits/modifier/'.$produit->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="libelle" class="form-label">Libellé :</label>
                        <input type="text" name="libelle" id="libelle" value="{{ $produit->libelle }}"
                               class="form-control form-control-lg" required>
                    </div>
                    <div class="mb-3">
                        <label for="prix_unitaire" class="form-label">Prix unitaire (MRU) :</label>
                        <input type="number" step="0.01" name="prix_unitaire" id="prix_unitaire"
                               value="{{ $produit->prix_unitaire }}" class="form-control form-control-lg" required>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-repeat"></i> Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
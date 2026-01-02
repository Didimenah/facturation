@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white text-center fs-4 fw-bold">
                🛒 Ajouter un nouveau produit
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/produits/ajouter') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="libelle" class="form-label">Libellé du produit :</label>
                        <input type="text" name="libelle" id="libelle" class="form-control form-control-lg" placeholder="Ex : Ordinateur portable" required>
                    </div>
                    <div class="mb-3">
                        <label for="prix_unitaire" class="form-label">Prix unitaire (MRU) :</label>
                        <input type="number" step="0.01" name="prix_unitaire" id="prix_unitaire" class="form-control form-control-lg" placeholder="Ex : 150000" required>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-cart-plus"></i> Ajouter le produit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">📦 Liste des produits</h2>
    <a href="{{ route('produits.ajouter') }}" class="btn btn-primary btn-lg">
        <i class="bi bi-plus-circle"></i> Ajouter un produit
    </a>
</div>

<div class="table-responsive shadow-sm rounded">
    <table class="table table-hover align-middle mb-0 bg-white">
        <thead class="table-success">
            <tr>
                <th>Libellé</th>
                <th>Prix unitaire (MRU)</th>
                <th class="text-center" style="width: 160px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $produit)
            <tr>
                <td>{{ $produit->libelle }}</td>
                <td>{{ number_format($produit->prix_unitaire, 2, ',', ' ') }}</td>
                <td class="text-center">
                    <a href="{{ route('produits.modifier', $produit->id) }}" class="btn btn-warning btn-sm me-1" title="Modifier">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="{{ route('produits.supprimer', $produit->id) }}" class="btn btn-danger btn-sm" 
                       onclick="return confirm('Supprimer ce produit ?')" title="Supprimer">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
            @endforeach
            @if($produits->isEmpty())
            <tr>
                <td colspan="3" class="text-center fst-italic text-muted">Aucun produit trouvé.</td>
            </tr>
            @endif
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-4">
    {{ $produits->links() }}
</div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center text-primary">Détail de la facture</h2>

    <div class="mb-4 text-end">
        <a href="{{ route('factures.pdf', $facture->id) }}" class="btn btn-outline-dark" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Télécharger la facture en PDF
        </a>
    </div>

    <div class="card p-4 mb-4 shadow-sm">
        <p><strong>Client :</strong> {{ $facture->client->nom }}</p>
        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</p>
    </div>

    <h4 class="text-secondary">Produits facturés</h4>
    <table class="table table-hover table-bordered mt-3">
        <thead class="table-light">
            <tr>
                <th>Produit</th>
                <th>Prix unitaire (MRU)</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($facture->produits as $produit)
                @php
                    $ligneTotal = $produit->prix_unitaire * $produit->pivot->quantite;
                    $total += $ligneTotal;
                @endphp
                <tr>
                    <td>{{ $produit->libelle }}</td>
                    <td>{{ number_format($produit->prix_unitaire, 2) }}</td>
                    <td>{{ $produit->pivot->quantite }}</td>
                    <td>{{ number_format($ligneTotal, 2) }} MRU</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="table-secondary">
                <td colspan="3" class="text-end"><strong>Total général</strong></td>
                <td><strong>{{ number_format($total, 2) }} MRU</strong></td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
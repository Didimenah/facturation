@extends('layouts.app')

@section('content')
<h2 class="mb-4">Liste des factures</h2>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('factures.ajouter') }}" class="btn btn-success">
        <i class="bi bi-file-earmark-plus-fill me-1"></i> Créer une facture
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover table-striped align-middle shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Client</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($factures as $facture)
            <tr>
                <td>{{ $facture->client->nom }}</td>
                <td>{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</td>
                <td class="text-end">
                    <a href="{{ route('factures.detail', $facture->id) }}" class="btn btn-outline-info btn-sm me-1">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                    <a href="{{ route('factures.supprimer', $facture->id) }}" class="btn btn-outline-danger btn-sm" onclick="return confirm('Supprimer cette facture ?')">
                        <i class="bi bi-trash-fill"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">Aucune facture enregistrée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-4">
    {{ $factures->links() }}
</div>
</div>
@endsection
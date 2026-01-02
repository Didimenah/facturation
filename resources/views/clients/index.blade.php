@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">📋 Liste des clients</h4>
                <a href="{{ route('clients.ajouter') }}" class="btn btn-success">
                    <i class="bi bi-person-plus"></i> Ajouter un client
                </a>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Adresse</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clients as $client)
                            <tr>
                                <td>{{ $client->nom }}</td>
                                <td>{{ $client->email }}</td>
                                <td>{{ $client->adresse }}</td>
                                <td>
                                    <a href="{{ route('clients.modifier', $client->id) }}" class="btn btn-warning btn-sm me-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('clients.supprimer', $client->id) }}" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Supprimer ce client ?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-muted">Aucun client trouvé.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
<div class="d-flex justify-content-center mt-4">
    {{ $clients->links() }}
</div>                
            </div>
        </div>
    </div>
</div>
@endsection
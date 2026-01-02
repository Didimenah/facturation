@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-warning text-dark text-center fs-4 fw-bold">
                ✏ Modifier les informations du client
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/clients/modifier/'.$client->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet :</label>
                        <input type="text" name="nom" id="nom" value="{{ $client->nom }}" class="form-control form-control-lg" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse Email :</label>
                        <input type="email" name="email" id="email" value="{{ $client->email }}" class="form-control form-control-lg" required>
                    </div>
                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse postale :</label>
                        <input type="text" name="adresse" id="adresse" value="{{ $client->adresse }}" class="form-control form-control-lg" required>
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
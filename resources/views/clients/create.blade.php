@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center fs-4">
                🧍‍♂ Ajouter un nouveau client
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/clients/ajouter') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom complet :</label>
                        <input type="text" name="nom" id="nom" class="form-control form-control-lg" placeholder="Entrez le nom" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse Email :</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg" placeholder="ex: nom@exemple.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse postale :</label>
                        <input type="text" name="adresse" id="adresse" class="form-control form-control-lg" placeholder="Entrez l'adresse" required>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-plus-circle"></i> Ajouter le client
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
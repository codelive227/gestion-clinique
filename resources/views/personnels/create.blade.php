@extends('layouts.app')
@section('title', 'Ajouter un Personnel')

@section('content')
<div class="container py-4 fade-in">

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4 py-3">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-person-plus-fill me-2"></i> Nouveau Personnel
            </h4>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('personnels.store') }}" method="POST">
                @csrf
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person-fill me-1 text-primary"></i>
                            Nom</label>
                        <input type="text" name="nom" class="form-control form-control-lg shadow-sm" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi-person-lines-fill me-1 text-primary"></i>
                            Prénom</label>
                        <input type="text" name="prenom" class="form-control form-control-lg shadow-sm">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"> <i class="bi-briefcase-fill me-1 text-primary"></i> Poste</label>
                        <select name="poste" class="form-select form-select-lg shadow-sm" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="Médecin">Médecin</option>
                            <option value="Infirmier">Infirmier</option>
                            <option value="Secrétaire">Secrétaire</option>
                            <option value="Technicien">Technicien</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"> <i class="bi-telephone-fill me-1 text-primary"></i> Téléphone</label>
                        <input type="text" name="telephone" class="form-control form-control-lg shadow-sm">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"> <i class="bi-cash-stack me-1 text-primary"></i> Salaire de Base (FCFA)</label>
                        <input type="number" name="salaire_base" class="form-control form-control-lg shadow-sm">
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('personnels.index') }}" class="btn btn-outline-secondary px-4 me-2">
                        <i class="bi bi-x-circle"></i> Annuler
                    </a>
                    <button class="btn btn-primary px-4 shadow-sm">
                        <i class="bi bi-check-circle"></i> Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection

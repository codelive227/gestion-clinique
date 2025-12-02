@extends('layouts.app')

@section('title', 'Ajouter une Recette')

@section('content')
<h3 class="mb-4">
    <i class="bi bi-cash-coin text-success me-2"></i> Nouvelle Recette
</h3>

<div class="card shadow-sm p-4 border-0 rounded-4">

    <form action="{{ route('recettes.store') }}" method="POST">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-card-text me-1"></i> Description
                </label>
                <input type="text" name="description" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-currency-dollar me-1"></i> Montant (FCFA)
                </label>
                <input type="number" name="montant" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-calendar-check me-1"></i> Date
                </label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-person-badge me-1"></i> Patient
                </label>
                <select name="patient_id" class="form-select" required>
                    <option disabled selected>Choisir un patient...</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">
                    <i class="bi bi-person-workspace me-1"></i> Personnel (optionnel)
                </label>
                <select name="personnel_id" class="form-select">
                    <option value="">Aucun</option>
                    @foreach ($personnels as $pers)
                        <option value="{{ $pers->id }}">{{ $pers->nom }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="text-end mt-4">
            <a href="{{ route('recettes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Annuler
            </a>

            <button class="btn btn-success px-4">
                <i class="bi bi-check2-circle"></i> Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Modifier une Recette')

@section('content')
<h3 class="mb-4">
    <i class="bi bi-pencil-square text-warning me-2"></i> Modifier Recette
</h3>

<div class="card shadow-sm p-4 border-0 rounded-4">

    <form action="{{ route('recettes.update', $recette->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-card-text me-1"></i> Description
                </label>
                <input type="text" name="description" value="{{ $recette->description }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-currency-exchange me-1"></i> Montant
                </label>
                <input type="number" name="montant" value="{{ $recette->montant }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-calendar-day me-1"></i> Date
                </label>
                <input type="date" name="date" value="{{ $recette->date }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">
                    <i class="bi bi-person-badge me-1"></i> Patient
                </label>
                <select name="patient_id" class="form-select">
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" @selected($patient->id == $recette->patient_id)>
                            {{ $patient->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">
                    <i class="bi bi-person-workspace me-1"></i> Personnel
                </label>
                <select name="personnel_id" class="form-select">
                    <option value="">Aucun</option>
                    @foreach ($personnels as $pers)
                        <option value="{{ $pers->id }}" @selected($pers->id == $recette->personnel_id)>
                            {{ $pers->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="text-end mt-4">
            <a href="{{ route('recettes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>

            <button class="btn btn-warning px-4">
                <i class="bi bi-save"></i> Mettre à jour
            </button>
        </div>

    </form>
</div>
@endsection

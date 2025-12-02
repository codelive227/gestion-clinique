@extends('layouts.app')
@section('title', 'Modifier Personnel')

@section('content')
<div class="container py-4 fade-in">

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-warning text-dark rounded-top-4 py-3">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-pencil-square me-2"></i> Modifier Personnel
            </h4>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('personnels.update', $personnel) }}" method="POST">
                @csrf @method('PUT')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person-fill me-1 text-primary"></i> Nom
                        </label>
                        <input type="text" name="nom" class="form-control form-control-lg shadow-sm" value="{{ $personnel->nom }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person-lines-fill me-1 text-primary"></i> Prénom
                        </label>
                        <input type="text" name="prenom" class="form-control form-control-lg shadow-sm" value="{{ $personnel->prenom }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-briefcase-fill me-1 text-primary"></i> Poste
                        </label>
                        <select name="poste" class="form-select form-select-lg shadow-sm" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="Médecin" {{ $personnel->poste == 'Médecin' ? 'selected' : '' }}>Médecin</option>
                            <option value="Infirmier" {{ $personnel->poste == 'Infirmier' ? 'selected' : '' }}>Infirmier</option>
                            <option value="Secrétaire" {{ $personnel->poste == 'Secrétaire' ? 'selected' : '' }}>Secrétaire</option>
                            <option value="Technicien" {{ $personnel->poste == 'Technicien' ? 'selected' : '' }}>Technicien</option>
                            <option value="Autre" {{ $personnel->poste == 'Autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-telephone-fill me-1 text-primary"></i> Téléphone
                        </label>
                        <input type="text" name="telephone" class="form-control form-control-lg shadow-sm" value="{{ $personnel->telephone }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-cash-stack me-1 text-primary"></i> Salaire de Base (FCFA)
                        </label>
                        <input type="number" name="salaire_base" class="form-control form-control-lg shadow-sm" value="{{ $personnel->salaire_base }}">
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('personnels.index') }}" class="btn btn-outline-secondary px-4 me-2">
                        <i class="bi bi-x-circle"></i> Annuler
                    </a>
                    <button class="btn btn-warning px-4 shadow-sm">
                        <i class="bi bi-check-circle"></i> Mettre à jour
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection

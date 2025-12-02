@extends('layouts.app')
@section('title', 'Modifier Dépense')

@section('content')
<div class="container py-4 fade-in">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-warning text-dark rounded-top-4 py-3">
            <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i> Modifier Dépense</h4>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('depenses.update', $depense) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-card-text me-1"></i>Description</label>
                        <input type="text" name="description" class="form-control form-control-lg shadow-sm" value="{{ $depense->description }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-currency-dollar me-1"></i>Montant</label>
                        <input type="number" step="0.01" name="montant" class="form-control form-control-lg shadow-sm" value="{{ $depense->montant }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-calendar-event me-1"></i>Date</label>
                        <input type="date" name="date" class="form-control form-control-lg shadow-sm" value="{{ $depense->date->format('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-tags me-1"></i>Type</label>
                        <select name="type" class="form-select form-select-lg shadow-sm" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="salaire" {{ $depense->type=='salaire' ? 'selected' : '' }}>Salaire</option>
                            <option value="achat" {{ $depense->type=='achat' ? 'selected' : '' }}>Achat</option>
                            <option value="entretien" {{ $depense->type=='entretien' ? 'selected' : '' }}>Entretien</option>
                            <option value="autre" {{ $depense->type=='autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-person-badge me-1"></i>Personnel</label>
                        <select name="personnel_id" class="form-select shadow-sm">
                            <option value="">-- Aucun --</option>
                            @foreach($personnels as $p)
                                <option value="{{ $p->id }}" {{ $depense->personnel_id == $p->id ? 'selected' : '' }}>{{ $p->nom }} {{ $p->prenom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-truck me-1"></i>Fournisseur</label>
                        <select name="fournisseur_id" class="form-select shadow-sm">
                            <option value="">-- Aucun --</option>
                            @foreach($fournisseurs as $f)
                                <option value="{{ $f->id }}" {{ $depense->fournisseur_id == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('depenses.index') }}" class="btn btn-outline-secondary px-4 me-2"><i class="bi bi-x-circle"></i> Annuler</a>
                    <button class="btn btn-warning px-4 shadow-sm"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

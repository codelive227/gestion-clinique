@extends('layouts.app')
@section('title', 'Détails personnel')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary mb-0">
        <i class="bi bi-person-badge-fill me-2"></i> Détails du personnel
    </h3>
    <a href="{{ route('personnels.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-lg border-0 rounded-4 overflow-hidden">

    <div class="card-header bg-primary text-white py-3">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-person-fill me-2"></i> {{ $personnel->nom }} {{ $personnel->prenom }}
        </h4>
        <span class="badge bg-info px-3 py-2 fs-6">{{ $personnel->poste }}</span>
    </div>

    <div class="card-body p-4">
        <div class="row g-4">

            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1"><i class="bi bi-telephone text-success me-1"></i> Téléphone</h6>
                    <p class="fw-semibold fs-6">{{ $personnel->telephone ?? '—' }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1"><i class="bi bi-cash-stack text-warning me-1"></i> Salaire</h6>
                    <p class="fw-semibold fs-6">{{ $personnel->salaire_base ? number_format($personnel->salaire_base,0,',',' ') . ' FCFA' : '—' }}</p>
                </div>
            </div>

        </div>

       <div class="mt-4 d-flex gap-2">
    <a href="{{ route('personnels.edit', $personnel->id) }}" class="btn btn-warning px-3">
    <i class="bi bi-pencil"></i> Modifier
</a>

<form action="{{ route('personnels.destroy', $personnel->id) }}" method="POST" class="d-inline">
    @csrf @method('DELETE')
    <button class="btn btn-danger px-3" onclick="return confirm('Supprimer ce personnel ?')">
        <i class="bi bi-trash"></i> Supprimer
    </button>
</form>

</div>


    </div>
</div>

@endsection

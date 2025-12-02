@extends('layouts.app')
@section('title', 'Détail Dépense')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">
        <i class="bi bi-cash-stack me-2"></i> Détail Dépense
    </h3>
    <a href="{{ route('depenses.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-lg border-0 rounded-4 fade-in">
    <div class="card-header bg-primary text-white py-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-card-text me-2"></i>{{ $depense->description }}</h4>
        <span class="badge bg-{{ ['salaire'=>'success','achat'=>'primary','entretien'=>'info','autre'=>'secondary'][$depense->type] }}">
            {{ ucfirst($depense->type) }}
        </span>
    </div>

    <div class="card-body p-4">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1"><i class="bi bi-currency-dollar text-success me-1"></i> Montant</h6>
                    <p class="fw-semibold">{{ number_format($depense->montant,2) }} FCFA</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1"><i class="bi bi-calendar-event text-info me-1"></i> Date</h6>
                    <p class="fw-semibold">{{ \Carbon\Carbon::parse($depense->date)->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> Personnel</h6>
                    <p class="fw-semibold">{{ $depense->personnel->nom ?? '—' }}</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1"><i class="bi bi-truck text-warning me-1"></i> Fournisseur</h6>
                    <p class="fw-semibold">{{ $depense->fournisseur->nom ?? '—' }}</p>
                </div>
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('depenses.edit', $depense) }}" class="btn btn-warning px-3">
                <i class="bi bi-pencil"></i> Modifier
            </a>

            <form action="{{ route('depenses.destroy', $depense) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger px-3" onclick="return confirm('Supprimer cette dépense ?')">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.fade-in { animation: fadeIn .5s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
</style>

@endsection

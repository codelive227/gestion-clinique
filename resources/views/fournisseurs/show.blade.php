@extends('layouts.app')
@section('title', 'Détails Fournisseur')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary mb-0">
        <i class="bi bi-truck-front-fill me-2"></i> Détails du Fournisseur
    </h3>
    <a href="{{ route('fournisseurs.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-lg border-0 rounded-4 overflow-hidden">

    <div class="card-header bg-primary text-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-building me-2"></i> {{ $fournisseur->nom }}
            </h4>

            @php
                $colors = [
                    'materiel_medicale' => 'success',
                    'pharmaceutiques' => 'primary',
                    'services' => 'warning',
                    'maintenance' => 'info',
                    'autres' => 'secondary'
                ];
            @endphp

            <span class="badge bg-{{ $colors[$fournisseur->types] ?? 'secondary' }} px-3 py-2 fs-6">
                {{ ucfirst(str_replace('_', ' ', $fournisseur->types)) }}
            </span>
        </div>
    </div>

    <div class="card-body p-4">

        <div class="row g-4">

            {{-- CONTACT --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1">
                        <i class="bi bi-person-lines-fill text-primary me-1"></i> Contact
                    </h6>
                    <p class="fw-semibold fs-6">{{ $fournisseur->contact ?? '—' }}</p>
                </div>
            </div>

            {{-- ADRESSE --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i> Adresse
                    </h6>
                    <p class="fw-semibold fs-6">{{ $fournisseur->adresse ?? '—' }}</p>
                </div>
            </div>

            {{-- EMAIL --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1">
                        <i class="bi bi-envelope-check-fill text-warning me-1"></i> Email
                    </h6>
                    <p class="fw-semibold fs-6">{{ $fournisseur->email ?? '—' }}</p>
                </div>
            </div>

            {{-- NOTES --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                    <h6 class="text-muted mb-1">
                        <i class="bi bi-journal-text text-success me-1"></i> Notes
                    </h6>
                    <p class="fst-italic">{{ $fournisseur->notes ?: 'Aucune note enregistrée.' }}</p>
                </div>
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-warning px-3">
                <i class="bi bi-pencil"></i> Modifier
            </a>

            <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger px-3" onclick="return confirm('Supprimer ce fournisseur ?')">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
        </div>

    </div>
</div>

@endsection

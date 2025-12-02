@extends('layouts.app')
@section('title', 'Modifier Fournisseur')

@section('content')
<div class="container py-4 fade-in">

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-warning text-dark rounded-top-4 py-3">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-pencil-square me-2"></i> Modifier Fournisseur
            </h4>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('fournisseurs.update', $fournisseur) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- Nom --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-building me-1 text-primary"></i>
                            Nom / Société
                        </label>
                        <input type="text" name="nom" 
                               class="form-control form-control-lg shadow-sm"
                               value="{{ $fournisseur->nom }}" required>
                    </div>

                    {{-- Contact --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person-lines-fill me-1 text-info"></i>
                            Contact (Responsable)
                        </label>
                        <input type="text" name="contact" 
                               class="form-control form-control-lg shadow-sm"
                               value="{{ $fournisseur->contact }}">
                    </div>

                    {{-- Téléphone --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-telephone me-1 text-success"></i>
                            Téléphone
                        </label>
                        <input type="text" name="telephone" 
                               class="form-control form-control-lg shadow-sm"
                               value="{{ $fournisseur->telephone }}">
                    </div>

                    {{-- Email --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-envelope-at me-1 text-warning"></i>
                            Email
                        </label>
                        <input type="email" name="email" 
                               class="form-control form-control-lg shadow-sm"
                               value="{{ $fournisseur->email }}">
                    </div>

                    {{-- Adresse --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-geo-alt me-1 text-danger"></i>
                            Adresse
                        </label>
                        <input type="text" name="adresse" 
                               class="form-control form-control-lg shadow-sm"
                               value="{{ $fournisseur->adresse }}">
                    </div>

                    {{-- Type --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-tags me-1 text-primary"></i>
                            Type de Fournisseur
                        </label>
                        <select name="types" class="form-select form-select-lg shadow-sm" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="materiel_medicale" {{ $fournisseur->types == 'materiel_medicale' ? 'selected' : '' }}>Matériel médical</option>
                            <option value="pharmaceutiques" {{ $fournisseur->types == 'pharmaceutiques' ? 'selected' : '' }}>Pharmaceutique</option>
                            <option value="servies" {{ $fournisseur->types == 'servies' ? 'selected' : '' }}>Services</option>
                            <option value="maintenance" {{ $fournisseur->types == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="autres" {{ $fournisseur->types == 'autres' ? 'selected' : '' }}>Autres</option>
                        </select>
                    </div>

                    {{-- Notes --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-journal-text me-1 text-secondary"></i>
                            Notes
                        </label>
                        <textarea name="notes" class="form-control shadow-sm" rows="3">{{ $fournisseur->notes }}</textarea>
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="mt-4 text-end">
                    <a href="{{ route('fournisseurs.index') }}" class="btn btn-outline-secondary px-4 me-2">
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

{{-- Petite animation d'apparition --}}
<style>
.fade-in {
    animation: fadeIn .5s ease-out;
}
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

@endsection

@extends('layouts.app')
@section('title', 'Ajouter un Fournisseur')

@section('content')
<div class="container py-4 fade-in">

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4 py-3">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-truck me-2"></i> Nouveau Fournisseur
            </h4>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('fournisseurs.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    {{-- Nom --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-building me-1 text-primary"></i>
                            Nom / Société
                        </label>
                        <input type="text" name="nom" class="form-control form-control-lg shadow-sm" required>
                    </div>

                    {{-- Contact --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person-lines-fill me-1 text-info"></i>
                            Contact (Responsable)
                        </label>
                        <input type="text" name="contact" class="form-control form-control-lg shadow-sm">
                    </div>

                    {{-- Téléphone --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-telephone me-1 text-success"></i>
                            Téléphone
                        </label>
                        <input type="text" name="telephone" class="form-control form-control-lg shadow-sm">
                    </div>

                    {{-- Email --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-envelope-at me-1 text-warning"></i>
                            Email
                        </label>
                        <input type="email" name="email" class="form-control form-control-lg shadow-sm">
                    </div>

                    {{-- Adresse --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-geo-alt me-1 text-danger"></i>
                            Adresse
                        </label>
                        <input type="text" name="adresse" class="form-control form-control-lg shadow-sm">
                    </div>

                    {{-- Type --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-tags me-1 text-primary"></i>
                            Type de Fournisseur
                        </label>
                        <select name="types" class="form-select form-select-lg shadow-sm" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="materiel_medicale">Matériel médical</option>
                            <option value="pharmaceutiques">Pharmaceutique</option>
                            <option value="servies">Services</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="autres">Autres</option>
                        </select>
                    </div>

                    {{-- Notes --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-journal-text me-1 text-secondary"></i>
                            Notes
                        </label>
                        <textarea name="notes" class="form-control shadow-sm" rows="3"
                                  placeholder="Infos utiles : délais, fiabilité, type de matériel…"></textarea>
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="mt-4 text-end">
                    <a href="{{ route('fournisseurs.index') }}" class="btn btn-outline-secondary px-4 me-2">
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

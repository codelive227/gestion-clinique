@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4 fw-bold">
        💼 Gestion des Factures
    </h2>

    {{-- ✅ Messages de succès --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📊 Statistiques globales --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-primary border-4">
                <div class="card-body">
                    <h6 class="text-muted">Total Factures</h6>
                    <h3 class="fw-bold">{{ $stats['total'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <h6 class="text-muted">Montant Total</h6>
                    <h3 class="fw-bold">{{ number_format($stats['montant_total'] ?? 0, 0, ',', ' ') }} F CFA</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <h6 class="text-muted">Factures Impayées</h6>
                    <h3 class="fw-bold text-warning">{{ $stats['impayes'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <h6 class="text-muted">Factures Payées</h6>
                    <h3 class="fw-bold text-success">{{ $stats['payes'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔎 Formulaire de recherche & filtres --}}
    <form method="GET" action="{{ route('factures.index') }}" class="card p-3 mb-4 shadow-sm">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Recherche</label>
                <input type="text" name="search" class="form-control" placeholder="Nom / ID facture" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous</option>
                    <option value="payé" {{ request('statut')=='payé' ? 'selected' : '' }}>Payé</option>
                    <option value="partiel" {{ request('statut')=='partiel' ? 'selected' : '' }}>Partiel</option>
                    <option value="impayé" {{ request('statut')=='impayé' ? 'selected' : '' }}>Impayé</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Mode Paiement</label>
                <select name="mode" class="form-select">
                    <option value="">Tous</option>
                    <option value="espèce" {{ request('mode')=='espèce' ? 'selected' : '' }}>Espèce</option>
                    <option value="carte" {{ request('mode')=='carte' ? 'selected' : '' }}>Carte</option>
                    <option value="chèque" {{ request('mode')=='chèque' ? 'selected' : '' }}>Chèque</option>
                    <option value="virement" {{ request('mode')=='virement' ? 'selected' : '' }}>Virement</option>
                    <option value="mynita" {{ request('mode')=='mynita' ? 'selected' : '' }}>Mynita</option>
                    <option value="amanata" {{ request('mode')=='amanata' ? 'selected' : '' }}>Amanata</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Du</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Au</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="col-md-1 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
    </form>

    {{-- 📋 Tableau des factures --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Liste des Factures</h5>
            <div>
                <a href="{{ route('factures.create') }}" class="btn btn-success btn-sm me-2">
                    <i class="bi bi-plus-circle"></i> Nouvelle Facture
                </a>
                <a href="{{ route('factures.export') }}" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Montant</th>
                        <th>Payé</th>
                        <th>Restant</th>
                        <th>Statut</th>
                        <th>Mode</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($factures as $facture)
                        <tr class="text-center">
                            <td>{{ $facture->id }}</td>
                            <td>{{ $facture->consultation->patient->nom ?? '' }} {{ $facture->consultation->patient->prenom ?? '' }}</td>
                            <td class="fw-bold">{{ number_format($facture->montant, 0, ',', ' ') }} F</td>
                            <td>{{ number_format($facture->total_regle, 0, ',', ' ') }} F</td>
                            <td>{{ number_format($facture->restant, 0, ',', ' ') }} F</td>
                            <td>
                                @if($facture->statut_paiement == 'payé')
                                    <span class="badge bg-success">Payé</span>
                                @elseif($facture->statut_paiement == 'partiel')
                                    <span class="badge bg-warning text-dark">Partiel</span>
                                @else
                                    <span class="badge bg-danger">Impayé</span>
                                @endif
                            </td>
                            <td>{{ ucfirst($facture->mode_paiement ?? '-') }}</td>
                            <td>{{ $facture->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('factures.show', $facture) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('factures.edit', $facture) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('factures.destroy', $facture) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette facture ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                                <a href="{{ route('factures.export.pdf', $facture->id) }}" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Aucune facture trouvée 😕
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 🔢 Pagination --}}
        <div class="card-footer">
            {{ $factures->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

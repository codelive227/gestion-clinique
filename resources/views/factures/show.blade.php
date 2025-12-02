@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h4 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-file-invoice"></i> Facture #FAC-{{ str_pad($facture->id,6,'0',STR_PAD_LEFT) }}
            </h4>
            <div>
                <a href="{{ route('factures.edit', $facture->id) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <a href="{{ route('factures.index') }}" class="btn btn-sm btn-secondary ms-2">
                    <i class="fas fa-list"></i> Retour
                </a>
            </div>
        </div>
        <div class="card-body">

            {{-- Informations Patient --}}
            <div class="card mb-4 border-left-primary">
                <div class="card-body">
                    <h5 class="text-primary"><i class="fas fa-user-injured"></i> Patient</h5>
                    <hr>
                    <p><strong>Nom :</strong> {{ $facture->consultation->patient->nom }}</p>
                    <p><strong>Prénom :</strong> {{ $facture->consultation->patient->prenom }}</p>
                    <p><strong>Téléphone :</strong> {{ $facture->consultation->patient->telephone }}</p>
                </div>
            </div>

            {{-- Détails Facture --}}
            <div class="card mb-4 border-left-success">
                <div class="card-body">
                    <h5 class="text-success"><i class="fas fa-file-invoice-dollar"></i> Détails Facture</h5>
                    <hr>
                    <p><strong>Montant :</strong> {{ number_format($facture->montant, 0, ',', ' ') }} FCFA</p>
                    <p><strong>Payé :</strong> {{ number_format($totalRegle, 0, ',', ' ') }} FCFA</p>
                    <p><strong>Reste :</strong> {{ number_format($reste, 0, ',', ' ') }} FCFA</p>
                    <p><strong>Statut :</strong>
                        @if($facture->statut_paiement == 'payé')
                            <span class="badge bg-success">Payé</span>
                        @elseif($facture->statut_paiement == 'partiel')
                            <span class="badge bg-warning text-dark">Partiel</span>
                        @else
                            <span class="badge bg-danger">Impayé</span>
                        @endif
                    </p>
                    <p><strong>Mode :</strong> {{ $facture->mode_paiement ?? 'Non spécifié' }}</p>
                </div>
            </div>

            {{-- Consultation --}}
            <div class="card border-left-info mb-4">
                <div class="card-body">
                    <h5 class="text-info"><i class="fas fa-stethoscope"></i> Consultation</h5>
                    <hr>
                    <p><strong>Date :</strong> {{ $facture->consultation->date_consultation }}</p>
                    <p><strong>Médecin :</strong> Dr. {{ $facture->consultation->medecin->nom ?? 'Non spécifié' }}</p>
                    <p><strong>Traitement :</strong> {{ $facture->consultation->traitement ?? 'Non renseigné' }}</p>
                </div>
            </div>

            <div class="text-end">
                <button class="btn btn-success me-2" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <a href="{{ route('factures.export.pdf', $facture->id) }}" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Exporter PDF
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

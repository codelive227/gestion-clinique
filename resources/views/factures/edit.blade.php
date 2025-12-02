@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h4 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-edit"></i> Modifier Facture #FAC-{{ str_pad($facture->id,6,'0',STR_PAD_LEFT) }}
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('factures.update', $facture->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="consultation_id" class="form-label"><i class="fas fa-calendar-check"></i> Consultation</label>
                        <select class="form-select @error('consultation_id') is-invalid @enderror" id="consultation_id" name="consultation_id" required>
                            <option value="">Sélectionner une consultation</option>
                            @foreach($consultations as $consultation)
                                <option value="{{ $consultation->id }}" {{ $facture->consultation_id == $consultation->id ? 'selected' : '' }}>
                                    {{ $consultation->patient->nom }} {{ $consultation->patient->prenom }} - {{ $consultation->date_consultation }}
                                </option>
                            @endforeach
                        </select>
                        @error('consultation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="montant" class="form-label"><i class="fas fa-euro-sign"></i> Montant (FCFA)</label>
                        <input type="number" step="0.01" class="form-control @error('montant') is-invalid @enderror" id="montant" name="montant" value="{{ old('montant', $facture->montant) }}" required>
                        @error('montant')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="mode_paiement" class="form-label"><i class="fas fa-credit-card"></i> Mode Paiement</label>
                        <select class="form-select @error('mode_paiement') is-invalid @enderror" id="mode_paiement" name="mode_paiement">
                            <option value="">-- Sélectionner --</option>
                            @foreach(['espèce','carte','chèque','virement','mynita','amanata'] as $mode)
                                <option value="{{ $mode }}" {{ old('mode_paiement', $facture->mode_paiement) == $mode ? 'selected' : '' }}>{{ ucfirst($mode) }}</option>
                            @endforeach
                        </select>
                        @error('mode_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="date_paiement" class="form-label"><i class="fas fa-calendar-day"></i> Date Paiement</label>
                        <input type="date" class="form-control @error('date_paiement') is-invalid @enderror" id="date_paiement" name="date_paiement" value="{{ old('date_paiement', optional($facture->date_paiement)->format('Y-m-d')) }}">
                        @error('date_paiement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Affichage du statut comme info -->
                <div class="mb-3">
                    <p><strong>Statut actuel:</strong> 
                        @if($facture->statut_paiement == 'payé')
                            <span class="badge bg-success">Payé</span>
                        @elseif($facture->statut_paiement == 'partiel')
                            <span class="badge bg-warning text-dark">Partiel</span>
                        @else
                            <span class="badge bg-danger">Impayé</span>
                        @endif
                    </p>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('factures.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

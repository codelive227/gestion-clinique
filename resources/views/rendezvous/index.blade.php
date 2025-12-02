@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h4 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-calendar-check-fill"></i> Liste des Rendez-vous
            </h4>
            {{-- Barre de recherche intégrée --}}
            <form method="GET" action="{{ route('rendezvous.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Rechercher..." value="{{ request('search') }}">
                <button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Médecin</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezvous as $rdv)
                        <tr>
                            <td>{{ $rdv->id }}</td>
                            <td>{{ $rdv->patient->nom }} {{ $rdv->patient->prenom }}</td>
                            <td>Dr. {{ $rdv->medecin->nom }}</td>
                            <td>{{ \Carbon\Carbon::parse($rdv->date)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($rdv->heure)->format('H:i') }}</td>
                            <td>
                                @php
                                    $colors = [
                                        'prévu' => 'warning',
                                        'terminé' => 'success',
                                        'annulé' => 'danger',
                                        'confirmé' => 'primary',
                                        'en attente' => 'secondary',
                                    ];
                                @endphp
                                <span class="badge bg-{{ $colors[$rdv->statut] ?? 'secondary' }}">
                                    {{ ucfirst($rdv->statut) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('rendezvous.show', $rdv->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Voir">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('rendezvous.edit', $rdv->id) }}" class="btn btn-sm btn-outline-success me-1" title="Modifier">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <form action="{{ route('rendezvous.destroy', $rdv->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce rendez-vous ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger me-1" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <a href="{{ route('rendezvous.recu', $rdv->id) }}" class="btn btn-sm btn-outline-danger" title="Télécharger reçu PDF">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Aucun rendez-vous trouvé.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Bootstrap --}}
            <div class="d-flex justify-content-end">
                {{ $rendezvous->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Liste du Personnel')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">
        <i class="bi bi-people-fill"></i> Personnel
    </h3>
    <a href="{{ route('personnels.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Nouveau Personnel
    </a>
</div>

<div class="card shadow border-0">
    <div class="card-body">

        {{-- Barre de Recherche --}}
        <form method="GET" class="mb-4">
            <div class="input-group input-group-lg shadow-sm">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control border-0"
                       placeholder="🔍 Rechercher par nom, prénom, poste...">
                <button class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>

        {{-- Tableau --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Poste</th>
                        <th>Téléphone</th>
                        <th>Salaire</th>
                        <th class="text-center" width="160">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($personnels as $p)

                    <tr class="fade-in">
                        <td class="fw-semibold">{{ $p->nom }}</td>
                        <td>{{ $p->prenom ?? '—' }}</td>

                        {{-- Badge Poste --}}
                        <td>
                            @php
                                $colors = [
                                    'Médecin' => 'success',
                                    'Infirmier' => 'info',
                                    'Secrétaire' => 'secondary',
                                    'Technicien' => 'warning',
                                    'Autre' => 'dark'
                                ];
                            @endphp
                            <span class="badge bg-{{ $colors[$p->poste] ?? 'secondary' }}">
                                {{ $p->poste }}
                            </span>
                        </td>

                        <td>{{ $p->telephone ?? '—' }}</td>

                        <td>
                            {{ $p->salaire_base 
                                ? number_format($p->salaire_base, 0, ',', ' ') . ' FCFA'
                                : '—'
                            }}
                        </td>

                        <td class="text-center">
                            <a href="{{ route('personnels.show', $p) }}"
                               class="btn btn-sm btn-outline-info shadow-sm">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('personnels.edit', $p) }}"
                               class="btn btn-sm btn-outline-warning shadow-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('personnels.destroy', $p) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Supprimer ce personnel ?')"
                                        class="btn btn-sm btn-outline-danger shadow-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Aucun personnel trouvé.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $personnels->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

<style>
.fade-in {
    animation: fadeIn .5s ease-out;
}
@keyframes fadeIn {
    from { opacity:0; transform:translateY(8px); }
    to { opacity:1; transform:translateY(0); }
}
</style>

@endsection

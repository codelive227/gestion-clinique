@extends('layouts.app')
@section('title', 'Liste des Dépenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">
        <i class="bi bi-cash-stack"></i> Dépenses
    </h3>
    <a href="{{ route('depenses.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Nouvelle Dépense
    </a>
</div>

<div class="card shadow border-0">
    <div class="card-body">

        {{-- Barre de recherche --}}
        <form method="GET" class="mb-4">
            <div class="input-group input-group-lg shadow-sm">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control border-0"
                       placeholder="🔍 Rechercher une dépense... (description, type, fournisseur, personnel)">
                <button class="btn btn-primary"><i class="bi bi-search"></i></button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Description</th>
                        <th>Montant</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Fournisseur / Personnel</th>
                        <th class="text-center" width="160">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @forelse($depenses as $d)
                        <tr class="fade-in">
                            <td>{{ $d->description }}</td>
                            <td>{{ number_format($d->montant, 2) }} FCFA</td>
                            <td>{{ \Carbon\Carbon::parse($d->date)->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $colors = [
                                        'salaire' => 'success',
                                        'achat' => 'primary',
                                        'entretien' => 'info',
                                        'autre' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $colors[$d->type] ?? 'secondary' }}">
                                    {{ ucfirst($d->type) }}
                                </span>
                            </td>
                            <td>
                                {{ $d->fournisseur->nom ?? $d->personnel->nom ?? '—' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('depenses.show', $d) }}" class="btn btn-sm btn-outline-info shadow-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('depenses.edit', $d) }}" class="btn btn-sm btn-outline-warning shadow-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('depenses.destroy', $d) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger shadow-sm"
                                            onclick="return confirm('Supprimer cette dépense ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Aucune dépense trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $depenses->links() }}</div>

    </div>
</div>

<style>
.fade-in { animation: fadeIn .5s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
</style>

@endsection

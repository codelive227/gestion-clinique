@extends('layouts.app')
@section('title', 'Liste des Fournisseurs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary">
        <i class="bi bi-truck"></i> Fournisseurs
    </h3>

    <a href="{{ route('fournisseurs.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Nouveau Fournisseur
    </a>
</div>

<div class="card shadow border-0">
    <div class="card-body">

        {{-- Barre de Recherche --}}
        <form method="GET" class="mb-4">
            <div class="input-group input-group-lg shadow-sm">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control border-0"
                       placeholder="🔍 Rechercher un fournisseur... (nom, contact, email)">
                <button class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Nom (Société)</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Adresse</th>
                        <th>Type</th>
                        <th>Notes</th>
                        <th class="text-center" width="160">Actions</th>
                    </tr>
                </thead>

                <tbody class="table-group-divider">
                    @forelse($fournisseurs as $f)
                        <tr class="fade-in">
                            <td class="fw-semibold">{{ $f->nom }}</td>
                            <td>{{ $f->contact ?? '—' }}</td>
                            <td>{{ $f->email ?? '—' }}</td>
                            <td>{{ $f->adresse ?? '—' }}</td>

                            <td>
                                @php
                                    $colors = [
                                        'materiel_medicale' => 'success',
                                        'pharmaceutiques' => 'primary',
                                        'servies' => 'warning',
                                        'maintenance' => 'info',
                                        'autres' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $colors[$f->types] ?? 'secondary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $f->types)) }}
                                </span>
                            </td>

                            <td>{{ $f->notes ? Str::limit($f->notes, 25) : '—' }}</td>

                            <td class="text-center">
                                <a href="{{ route('fournisseurs.show', $f) }}" 
                                   class="btn btn-sm btn-outline-info shadow-sm">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('fournisseurs.edit', $f) }}" 
                                   class="btn btn-sm btn-outline-warning shadow-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('fournisseurs.destroy', $f) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger shadow-sm"
                                            onclick="return confirm('Supprimer ce fournisseur ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Aucun fournisseur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $fournisseurs->links() }}
        </div>

    </div>
</div>

{{-- Petite animation fade-in --}}
<style>
.fade-in {
    animation: fadeIn .4s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

@endsection

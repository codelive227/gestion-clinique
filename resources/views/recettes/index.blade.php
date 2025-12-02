@extends('layouts.app')

@section('title', 'Liste des Recettes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
        <i class="bi bi-cash-coin text-success me-2"></i> Recettes
    </h3>

    <a href="{{ route('recettes.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Ajouter une Recette
    </a>
</div>

{{-- Barre de recherche --}}
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Rechercher une recette..."
               class="form-control border-success">

        <button class="btn btn-success">
            <i class="bi bi-search"></i>
        </button>
    </div>
</form>

{{-- Tableau --}}
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover table-striped mb-0">
            <thead class="table-success">
                <tr>
                    <th>ID</th>
                    <th>Description</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Personnel</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recettes as $recette)
                    <tr>
                        <td><span class="badge bg-dark">{{ $recette->id }}</span></td>

                        <td>{{ $recette->description }}</td>

                        <td>
                            <strong class="text-success">
                                {{ number_format($recette->montant, 0, ',', ' ') }} FCFA
                            </strong>
                        </td>

                        <td>
                            <i class="bi bi-calendar-check text-success"></i>
                            {{ $recette->date }}
                        </td>

                        <td>
                            <i class="bi bi-person-fill text-primary"></i>
                            {{ $recette->patient->nom ?? '—' }}
                        </td>

                        <td>
                            <i class="bi bi-person-badge text-info"></i>
                            {{ $recette->personnel->nom ?? '—' }}
                        </td>

                        <td class="text-center">
                            <a href="{{ route('recettes.show', $recette->id) }}"
                               class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('recettes.edit', $recette->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('recettes.destroy', $recette->id) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Supprimer cette recette ?')">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="bi bi-emoji-frown text-muted fs-3"></i><br>
                            Aucune recette trouvée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $recettes->links() }}
</div>
@endsection

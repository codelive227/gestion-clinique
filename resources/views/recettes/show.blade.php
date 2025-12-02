@extends('layouts.app')

@section('title', 'Détails Recette')

@section('content')
<h3 class="mb-4">
    <i class="bi bi-receipt text-success me-2"></i> Détails de la Recette
</h3>

<div class="card shadow-sm p-4 border-0 rounded-4">

    <p><strong>Description :</strong> {{ $recette->description }}</p>

    <p><strong>Montant :</strong>
        <span class="text-success fw-bold">
            {{ number_format($recette->montant, 0, ',', ' ') }} FCFA
        </span>
    </p>

    <p><strong>Date :</strong> {{ $recette->date }}</p>

    <p><strong>Patient :</strong> {{ $recette->patient->nom }}</p>

    <p><strong>Personnel :</strong> {{ $recette->personnel->nom ?? '—' }}</p>


    <div class="d-flex justify-content-between mt-4">

        <a href="{{ route('recettes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>

        <div class="d-flex gap-2">

            <a href="{{ route('recettes.edit', $recette->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Modifier
            </a>

            <form action="{{ route('recettes.destroy', $recette->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">
                    <i class="bi bi-trash3"></i> Supprimer
                </button>
            </form>

        </div>

    </div>

</div>
@endsection

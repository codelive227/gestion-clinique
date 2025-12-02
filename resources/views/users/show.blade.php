@extends('layouts.app')

@section('title', 'Détails utilisateur')

@section('content')
<h3 class="mb-4">
    <i class="bi bi-person-badge text-success me-2"></i> Détails de l'utilisateur
</h3>

<div class="card shadow-sm p-4 border-0 rounded-4">
    <p><strong>Nom :</strong> {{ $user->name }}</p>
    <p><strong>Email :</strong> {{ $user->email }}</p>
    <p><strong>Rôle :</strong> {{ ucfirst($user->role) }}</p>
    <p><strong>Créé le :</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Dernière mise à jour :</strong> {{ $user->updated_at->format('d/m/Y H:i') }}</p>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Modifier
            </a>

            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">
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

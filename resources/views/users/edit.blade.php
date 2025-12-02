@extends('layouts.app')

@section('title', 'Modifier utilisateur')

@section('content')
<h3 class="mb-4">
    <i class="bi bi-person-gear text-warning me-2"></i> Modifier l'utilisateur : {{ $user->name }}
</h3>

<div class="card shadow-sm p-4 border-0 rounded-4">
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-bold"><i class="bi bi-person me-1"></i> Nom</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold"><i class="bi bi-envelope me-1"></i> Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold"><i class="bi bi-lock me-1"></i> Mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold"><i class="bi bi-lock-fill me-1"></i> Confirmer mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold"><i class="bi bi-briefcase me-1"></i> Rôle</label>
                <select name="role" class="form-select" required>
                    <option value="admin" {{ old('role', $user->role)=='admin' ? 'selected' : '' }}>Admin</option>
                    <option value="medecin" {{ old('role', $user->role)=='medecin' ? 'selected' : '' }}>Médecin</option>
                    <option value="secretaire" {{ old('role', $user->role)=='secretaire' ? 'selected' : '' }}>Secrétaire</option>
                </select>
            </div>

        </div>

        <div class="text-end mt-4">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Annuler
            </a>
            <button class="btn btn-warning px-4">
                <i class="bi bi-pencil-square"></i> Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection

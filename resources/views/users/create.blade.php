@extends('layouts.app')

@section('title', 'Ajouter un utilisateur')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-person-plus text-success me-2"></i> Ajouter un nouvel utilisateur</h3>
    <a href="{{ route('users.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="row g-4">
                {{-- Nom --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="bi bi-person me-1"></i> Nom</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Email --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="bi bi-envelope me-1"></i> Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" >
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Mot de passe --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="bi bi-lock me-1"></i> Mot de passe</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Confirmation mot de passe --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="bi bi-lock-fill me-1"></i> Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                {{-- Rôle --}}
                <div class="col-md-6">
                    <label class="form-label fw-bold"><i class="bi bi-briefcase me-1"></i> Rôle</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                        <option value="medecin" {{ old('role')=='medecin' ? 'selected' : '' }}>Médecin</option>
                        <option value="secretaire" {{ old('role')=='secretaire' ? 'selected' : '' }}>Secrétaire</option>
                    </select>
                    @error('role') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('users.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Annuler</a>
                <button class="btn btn-success px-4"><i class="bi bi-check2-circle"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>

@endsection

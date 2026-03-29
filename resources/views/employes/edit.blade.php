@extends('layouts.app')
@section('title', 'Modifier Employé')
@section('content')
<h2 class="mb-4">Modifier Employé</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('employes.update', $employe) }}" method="POST">
            @csrf @method('PUT')

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom', $employe->nom) }}">
                    @error('nom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom', $employe->prenom) }}">
                    @error('prenom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $employe->email) }}">
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $employe->telephone) }}">
                    @error('telephone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Rôle</label>
                    <select name="role" class="form-control @error('role') is-invalid @enderror">
                        <option value="Admin" {{ $employe->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Médecin" {{ $employe->role == 'Médecin' ? 'selected' : '' }}>Médecin</option>
                        <option value="Secrétaire" {{ $employe->role == 'Secrétaire' ? 'selected' : '' }}>Secrétaire</option>
                        <option value="Pharmacien" {{ $employe->role == 'Pharmacien' ? 'selected' : '' }}>Pharmacien</option>
                    </select>
                    @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fonction</label>
                    <input type="text" name="fonction" class="form-control @error('fonction') is-invalid @enderror" value="{{ old('fonction', $employe->fonction) }}">
                    @error('fonction')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('employes.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection

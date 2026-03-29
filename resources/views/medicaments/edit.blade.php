@extends('layouts.app')
@section('title', 'Modifier Médicament')
@section('content')
<h2 class="mb-4">Modifier Médicament</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('medicaments.update', $medicament) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nom du Médicament</label>
                <input type="text" name="nom_medicament" class="form-control @error('nom_medicament') is-invalid @enderror" value="{{ old('nom_medicament', $medicament->nom_medicament) }}">
                @error('nom_medicament')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $medicament->description) }}</textarea>
                @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input type="number" name="prix" class="form-control @error('prix') is-invalid @enderror" step="0.01" value="{{ old('prix', $medicament->prix) }}">
                @error('prix')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('medicaments.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection

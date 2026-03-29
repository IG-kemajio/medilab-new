@extends('layouts.app')
@section('title', 'Médicaments')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Médicaments</h2>
    <a href="{{ route('medicaments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouveau Médicament
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicaments as $medicament)
                    <tr>
                        <td>{{ $medicament->nom_medicament }}</td>
                        <td>{{ substr($medicament->description, 0, 50) }}...</td>
                        <td>{{ number_format($medicament->prix, 0) }} FCFA</td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('medicaments.show', $medicament->id_medicament)"
                                :editRoute="route('medicaments.edit', $medicament->id_medicament)"
                                :deleteRoute="route('medicaments.destroy', $medicament->id_medicament)"
                                model="médicament"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Aucun médicament</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $medicaments->links() }}</div>

@endsection

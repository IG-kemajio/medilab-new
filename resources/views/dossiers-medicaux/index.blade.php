@extends('layouts.app')
@section('title', 'Dossiers Médicaux')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dossiers Médicaux</h2>
    <a href="{{ route('dossiers-medicaux.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouveau Dossier
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Date Création</th>
                    <th>Information Médicale</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dossiers as $dossier)
                    <tr>
                        <td>{{ $dossier->patient->nom }} {{ $dossier->patient->prenom }}</td>
                        <td>{{ $dossier->date_creation->format('d/m/Y') }}</td>
                        <td>{{ substr($dossier->information_medical, 0, 30) }}...</td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('dossiers-medicaux.show', $dossier->id_dossier)"
                                :editRoute="route('dossiers-medicaux.edit', $dossier->id_dossier)"
                                :deleteRoute="route('dossiers-medicaux.destroy', $dossier->id_dossier)"
                                model="dossier"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Aucun dossier</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $dossiers->links() }}</div>

@endsection

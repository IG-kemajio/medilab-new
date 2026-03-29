@extends('layouts.app')
@section('title', 'Employés')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Employés</h2>
    <a href="{{ route('employes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouvel Employé
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Fonction</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employes as $employe)
                    <tr>
                        <td>{{ $employe->nom }}</td>
                        <td>{{ $employe->prenom }}</td>
                        <td>{{ $employe->email }}</td>
                        <td>
                            <span class="badge bg-{{ $employe->role == 'Admin' ? 'danger' : ($employe->role == 'Médecin' ? 'primary' : ($employe->role == 'Pharmacien' ? 'warning' : 'info')) }}">
                                {{ $employe->role }}
                            </span>
                        </td>
                        <td>{{ $employe->fonction }}</td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('employes.show', $employe->id_employe)"
                                :editRoute="route('employes.edit', $employe->id_employe)"
                                :deleteRoute="route('employes.destroy', $employe->id_employe)"
                                model="employé"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Aucun employé</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $employes->links() }}</div>

@endsection

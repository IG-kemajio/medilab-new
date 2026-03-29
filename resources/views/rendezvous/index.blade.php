@extends('layouts.app')
@section('title', 'Rendez-vous')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Rendez-vous</h2>
    <a href="{{ route('rendezvous.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouveau RDV
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rendezvous as $rdv)
                    <tr>
                        <td>{{ $rdv->patient->nom }} {{ $rdv->patient->prenom }}</td>
                        <td>{{ $rdv->medecin->nom }}</td>
                        <td>{{ $rdv->date_rdv->format('d/m/Y') }}</td>
                        <td>{{ $rdv->heure_rdv }}</td>
                        <td>{{ substr($rdv->motif, 0, 30) }}...</td>
                        <td>
                            <span class="badge bg-{{ $rdv->statut == 'Confirmé' ? 'success' : ($rdv->statut == 'Annulé' ? 'danger' : 'warning') }}">
                                {{ $rdv->statut }}
                            </span>
                        </td>
                        <td>
                            <x-action-buttons
                                :showRoute="route('rendezvous.show', $rdv->id_rendezvous)"
                                :editRoute="route('rendezvous.edit', $rdv->id_rendezvous)"
                                :deleteRoute="route('rendezvous.destroy', $rdv->id_rendezvous)"
                                model="rendez-vous"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Aucun rendez-vous</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $rendezvous->links() }}
</div>

@endsection

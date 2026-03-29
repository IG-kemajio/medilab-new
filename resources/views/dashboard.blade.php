@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div style="padding: 20px;">
    <h2 class="mb-4">Tableau de Bord</h2>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Patients</h5>
                    <p class="card-text" style="font-size: 2rem;">{{ $totalPatients }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Rendez-vous</h5>
                    <p class="card-text" style="font-size: 2rem;">{{ $totalRendezvous }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Consultations</h5>
                    <p class="card-text" style="font-size: 2rem;">{{ $totalConsultations }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Médicaments</h5>
                    <p class="card-text" style="font-size: 2rem;">{{ $totalMedicaments }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Derniers Patients</h5>
                </div>
                <div class="card-body">
                    <p>Statistiques patients</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Rendez-vous Prochains</h5>
                </div>
                <div class="card-body">
                    <p>Statistiques rendez-vous</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

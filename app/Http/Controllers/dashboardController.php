<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Rendezvous;
use App\Models\Medicament;
use App\Models\Consultation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        $totalRendezvous = Rendezvous::count();
        $totalMedicaments = Medicament::count();
        $totalConsultations = Consultation::count();

        return view('dashboard', compact(
            'totalPatients',
            'totalRendezvous',
            'totalMedicaments',
            'totalConsultations'
        ));
    }
}

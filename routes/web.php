<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RendezvousController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ExamenMedicalController;
use App\Http\Controllers\DossierMedicalController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\MessageController;

// Routes publiques
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Routes authentifiées
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PATIENTS
    Route::middleware('role:admin,secrétaire')->group(function () {
        Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
        Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
    });

    Route::middleware('role:admin,secrétaire,médecin')->group(function () {
        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    });

    // RENDEZ-VOUS
    Route::middleware('role:Secrétaire,Médecin,Admin')->group(function () {
        Route::get('/rendezvous', [RendezvousController::class, 'index'])->name('rendezvous.index');
        Route::get('/rendezvous/create', [RendezvousController::class, 'create'])->name('rendezvous.create');
        Route::post('/rendezvous', [RendezvousController::class, 'store'])->name('rendezvous.store');
        Route::get('/rendezvous/{rendezvous}', [RendezvousController::class, 'show'])->name('rendezvous.show');
        Route::get('/rendezvous/{rendezvous}/edit', [RendezvousController::class, 'edit'])->name('rendezvous.edit');
        Route::put('/rendezvous/{rendezvous}', [RendezvousController::class, 'update'])->name('rendezvous.update');
        Route::delete('/rendezvous/{rendezvous}', [RendezvousController::class, 'destroy'])->name('rendezvous.destroy');
    });

    // CONSULTATIONS
    Route::middleware('role:Médecin,Admin')->group(function () {
        Route::resource('consultations', ConsultationController::class)->parameters(['consultation' => 'consultation:id_consultation']);
    });

    // EXAMENS MÉDICAUX
    Route::middleware('role:Médecin,Admin')->group(function () {
        Route::get('/examens-medicaux', [ExamenMedicalController::class, 'index'])->name('examens-medicaux.index');
        Route::get('/examens-medicaux/create', [ExamenMedicalController::class, 'create'])->name('examens-medicaux.create');
        Route::post('/examens-medicaux', [ExamenMedicalController::class, 'store'])->name('examens-medicaux.store');
        Route::get('/examens-medicaux/{examenMedical}', [ExamenMedicalController::class, 'show'])->name('examens-medicaux.show');
        Route::get('/examens-medicaux/{examenMedical}/edit', [ExamenMedicalController::class, 'edit'])->name('examens-medicaux.edit');
        Route::put('/examens-medicaux/{examenMedical}', [ExamenMedicalController::class, 'update'])->name('examens-medicaux.update');
        Route::delete('/examens-medicaux/{examenMedical}', [ExamenMedicalController::class, 'destroy'])->name('examens-medicaux.destroy');
    });

    // DOSSIERS MÉDICAUX
    Route::middleware('role:Médecin,Admin')->group(function () {
        Route::get('/dossiers-medicaux', [DossierMedicalController::class, 'index'])->name('dossiers-medicaux.index');
        Route::get('/dossiers-medicaux/create', [DossierMedicalController::class, 'create'])->name('dossiers-medicaux.create');
        Route::post('/dossiers-medicaux', [DossierMedicalController::class, 'store'])->name('dossiers-medicaux.store');
        Route::get('/dossiers-medicaux/{dossierMedical}', [DossierMedicalController::class, 'show'])->name('dossiers-medicaux.show');
        Route::get('/dossiers-medicaux/{dossierMedical}/edit', [DossierMedicalController::class, 'edit'])->name('dossiers-medicaux.edit');
        Route::put('/dossiers-medicaux/{dossierMedical}', [DossierMedicalController::class, 'update'])->name('dossiers-medicaux.update');
        Route::delete('/dossiers-medicaux/{dossierMedical}', [DossierMedicalController::class, 'destroy'])->name('dossiers-medicaux.destroy');
        Route::get('/dossiers-medicaux/{dossierMedical}/pdf', [DossierMedicalController::class, 'generatePDF'])->name('dossiers-medicaux.pdf');
    });

    // PRESCRIPTIONS
    Route::middleware('role:Médecin,Admin')->group(function () {
        Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('/prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
        Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
        Route::get('/prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
        Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
    });

    // MÉDICAMENTS
    Route::middleware('role:Pharmacien,Admin')->group(function () {
        Route::resource('medicaments', MedicamentController::class)->parameters(['medicament' => 'medicament:id_medicament']);
    });

    // STOCKS
    Route::middleware('role:Pharmacien,Admin')->group(function () {
        Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
        Route::get('/stocks/create', [StockController::class, 'create'])->name('stocks.create');
        Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');
        Route::get('/stocks/{stock}', [StockController::class, 'show'])->name('stocks.show');
        Route::get('/stocks/{stock}/edit', [StockController::class, 'edit'])->name('stocks.edit');
        Route::put('/stocks/{stock}', [StockController::class, 'update'])->name('stocks.update');
        Route::delete('/stocks/{stock}', [StockController::class, 'destroy'])->name('stocks.destroy');
    });

    // FACTURES
    Route::middleware('role:Secrétaire,Pharmacien,Admin')->group(function () {
        Route::resource('factures', FactureController::class)->parameters(['facture' => 'facture:id_facture']);
        Route::get('/factures/{facture}/pdf', [FactureController::class, 'generatePDF'])->name('factures.pdf');
    });

    // EMPLOYÉS
    Route::middleware('role:Admin')->group(function () {
        Route::get('/employes', [EmployeController::class, 'index'])->name('employes.index');
        Route::get('/employes/create', [EmployeController::class, 'create'])->name('employes.create');
        Route::post('/employes', [EmployeController::class, 'store'])->name('employes.store');
        Route::get('/employes/{employe}', [EmployeController::class, 'show'])->name('employes.show');
        Route::get('/employes/{employe}/edit', [EmployeController::class, 'edit'])->name('employes.edit');
        Route::put('/employes/{employe}', [EmployeController::class, 'update'])->name('employes.update');
        Route::delete('/employes/{employe}', [EmployeController::class, 'destroy'])->name('employes.destroy');
    });

    // NOTIFICATIONS
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'mark_as_read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'mark_all_as_read'])->name('notifications.read-all');

    // CHAT IA MÉDICAL
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
    Route::post('/chat/clear', [ChatController::class, 'clear'])->name('chat.clear');

   // MESSAGES INTERNES
Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{contactId}/get', [MessageController::class, 'getMessages'])->name('messages.get');
    Route::post('/messages/send', [MessageController::class, 'send'])->name('messages.send');
    Route::get('/messages/unread-count', [MessageController::class, 'getUnreadCount'])->name('messages.unread-count');
});
});

// Routes Auth (Breeze)
require __DIR__.'/auth.php';

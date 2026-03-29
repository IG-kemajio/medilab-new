<?php

namespace App\Observers;

use App\Models\Rendezvous;
use App\Models\Notification;
use App\Models\Employe;

class RendezvousObserver
{
    public function created(Rendezvous $rendezvous): void
    {
        // Notifier le médecin
        if ($rendezvous->id_medecin) {
            Notification::create([
                'id_employe' => $rendezvous->id_medecin,
                'id_rendezvous' => $rendezvous->id_rendezvous,
                'type' => 'rdv_created',
                'message' => "Nouveau RDV créé avec {$rendezvous->patient->nom} {$rendezvous->patient->prenom} le {$rendezvous->date_rdv->format('d/m/Y à H:i')}",
            ]);
        }

        // Notifier tous les admins
        Employe::where('role', 'Admin')->each(function ($admin) use ($rendezvous) {
            Notification::create([
                'id_employe' => $admin->id_employe,
                'id_rendezvous' => $rendezvous->id_rendezvous,
                'type' => 'rdv_created',
                'message' => "Nouveau RDV créé : {$rendezvous->patient->nom} {$rendezvous->patient->prenom}",
            ]);
        });
    }

    public function updated(Rendezvous $rendezvous): void
    {
        if ($rendezvous->isDirty('statut')) {
            Notification::create([
                'id_employe' => $rendezvous->id_medecin,
                'id_rendezvous' => $rendezvous->id_rendezvous,
                'type' => 'rdv_cancelled',
                'message' => "RDV avec {$rendezvous->patient->nom} a été {$rendezvous->statut}",
            ]);
        }
    }

    public function deleted(Rendezvous $rendezvous): void
    {
        Notification::create([
            'id_employe' => $rendezvous->id_medecin,
            'id_rendezvous' => $rendezvous->id_rendezvous,
            'type' => 'rdv_cancelled',
            'message' => "RDV avec {$rendezvous->patient->nom} {$rendezvous->patient->prenom} a été supprimé",
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rendezvous extends Model
{
    protected $table = 'rendezvous';
    protected $primaryKey = 'id_rendezvous';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
    'date_rdv',
    'heure_rdv',
    'statut',
    'motif',  // ← AJOUTE
    'id_patient',
    'id_medecin',
];

    protected $casts = [
        'date_rdv' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient', 'id_patient');
    }

    public function medecin()
    {
        return $this->belongsTo(Employe::class, 'id_medecin', 'id_employe');
    }

    public function getRouteKeyName()
    {
        return 'id_rendezvous';
    }
}

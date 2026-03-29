<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DossierMedical extends Model
{
    protected $table = 'dossiers_medicaux';
    protected $primaryKey = 'id_dossier';

   protected $fillable = [
    'date_creation',
    'information_medical',  // ← AJOUTE
    
    'id_patient',
];

    protected $casts = [
        'date_creation' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient', 'id_patient');
    }
}

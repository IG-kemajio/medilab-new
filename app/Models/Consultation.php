<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $table = 'consultations';
    protected $primaryKey = 'id_consultation';

   protected $fillable = [
    'date_consultation',
    'diagnostic',
    'observation',  // ← AJOUTE
    'id_patient',
    'id_medecin',
];

    protected $casts = [
        'date_consultation' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient', 'id_patient');
    }

    public function medecin()
    {
        return $this->belongsTo(Employe::class, 'id_medecin', 'id_employe');
    }
}

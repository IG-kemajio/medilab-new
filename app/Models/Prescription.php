<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $table = 'prescriptions';
    protected $primaryKey = 'id_prescription';

    protected $fillable = [
        'date_prescription',
        'posologie',
        'duree',
    
        'id_patient',
        'id_medecin',
        'id_medicament',
    ];

    protected $casts = [
        'date_prescription' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient', 'id_patient');
    }

    public function medecin()
    {
        return $this->belongsTo(Employe::class, 'id_medecin', 'id_employe');
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class, 'id_medicament', 'id_medicament');
    }

    public function getRouteKeyName()
    {
        return 'id_prescription';
    }
}

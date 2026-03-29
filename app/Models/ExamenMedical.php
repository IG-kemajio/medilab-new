<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamenMedical extends Model
{
    protected $table = 'examens_medicaux';
    protected $primaryKey = 'id_examen';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'nom_examen',
        'resultat',
        'date_examen',
        'id_patient',
        'id_medecin',
    ];

    protected $casts = [
        'date_examen' => 'date',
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
        return 'id_examen';
    }
}

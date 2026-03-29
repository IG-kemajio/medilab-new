<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'id_patient';
    protected $fillable = [
        'numero_identification',
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'telephone',
        'adresse',
        'email',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    // Relations
    public function rendezvous()
    {
        return $this->hasMany(Rendezvous::class, 'id_patient', 'id_patient');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'id_patient', 'id_patient');
    }

    public function examens()
    {
        return $this->hasMany(ExamenMedical::class, 'id_patient', 'id_patient');
    }

    public function factures()
    {
        return $this->hasMany(Facture::class, 'id_patient', 'id_patient');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'id_patient', 'id_patient');
    }

    public function dossierMedical()
    {
        return $this->hasOne(DossierMedical::class, 'id_patient', 'id_patient');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $table = 'factures';
    protected $primaryKey = 'id_facture';

    protected $fillable = [
        'date_facture',
        'montant_total',
        'statut_paiement',
        'id_patient',
    ];

    protected $casts = [
        'date_facture' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient', 'id_patient');
    }
}

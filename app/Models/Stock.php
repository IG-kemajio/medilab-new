<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $table = 'stocks';
    protected $primaryKey = 'id_stock';

    protected $fillable = [
        'quantite',
        'date_expiration',
        'id_medicament',
    ];

    protected $casts = [
        'date_expiration' => 'date',
    ];

    public function medicament()
    {
        return $this->belongsTo(Medicament::class, 'id_medicament', 'id_medicament');
    }

    public function getRouteKeyName()
    {
        return 'id_stock';
    }
}

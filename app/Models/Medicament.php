<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    protected $table = 'medicaments';
    protected $primaryKey = 'id_medicament';

    protected $fillable = [
        'nom_medicament',
        'description',
        'prix',
    ];

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'id_medicament', 'id_medicament');
    }
}

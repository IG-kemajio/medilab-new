<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';
    protected $fillable = ['id_employe_from', 'id_employe_to', 'contenu', 'lu'];
    protected $dates = ['created_at', 'updated_at'];

    public function from()
    {
        return $this->belongsTo(Employe::class, 'id_employe_from', 'id_employe');
    }

    public function to()
    {
        return $this->belongsTo(Employe::class, 'id_employe_to', 'id_employe');
    }

    public function markAsRead()
    {
        $this->update(['lu' => true]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chats';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id_employe',
        'message',
        'response',
        'type' // 'user' ou 'ia'
    ];

    protected $dates = ['created_at', 'updated_at'];

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe', 'id_employe');
    }
}

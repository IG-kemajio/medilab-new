<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['id_employe', 'id_rendezvous', 'type', 'message', 'read_at'];

    protected $dates = ['read_at', 'created_at', 'updated_at'];

    public function employe()
    {
        return $this->belongsTo(Employe::class, 'id_employe', 'id_employe');
    }

    public function rendezvous()
    {
        return $this->belongsTo(Rendezvous::class, 'id_rendezvous', 'id_rendezvous');
    }

    public function isRead()
    {
        return $this->read_at !== null;
    }

    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }
}

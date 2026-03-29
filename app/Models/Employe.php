<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employe extends Authenticatable
{
    use Notifiable;

    protected $table = 'employes';
    protected $primaryKey = 'id_employe';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'role',
        'fonction',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }

    // Vérifier le rôle
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    // Vérifier plusieurs rôles
    public function hasAnyRole($roles)
    {
        return in_array($this->role, (array) $roles);
    }

    // Vérifier les permissions
    public function canAccess($resource)
    {
        $permissions = [
            'Médecin' => ['patients', 'rendezvous', 'consultations', 'examens-medicaux', 'dossiers-medicaux', 'prescriptions'],
            'Secrétaire' => ['patients', 'rendezvous', 'factures'],
            'Pharmacien' => ['medicaments', 'stocks', 'factures'],
            'Admin' => ['patients', 'rendezvous', 'consultations', 'examens-medicaux', 'dossiers-medicaux', 'prescriptions', 'medicaments', 'stocks', 'factures'],
        ];

        return in_array($resource, $permissions[$this->role] ?? []);
    }
    public function notifications()
{
    return $this->hasMany(Notification::class, 'id_employe', 'id_employe');
}
}

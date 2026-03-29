<?php

namespace Database\Seeders;

use App\Models\Employe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        Employe::create([
            'nom' => 'Admin',
            'prenom' => 'System',
            'telephone' => '0600000000',
            'email' => 'admin@medilab.com',
            'role' => 'Admin',
            'fonction' => 'Administrateur',
            'password' => Hash::make('password'),
        ]);

        // Médecin
        Employe::create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'telephone' => '0601010101',
            'email' => 'medecin@medilab.com',
            'role' => 'Médecin',
            'fonction' => 'Médecin Généraliste',
            'password' => Hash::make('password'),
        ]);

        // Secrétaire
        Employe::create([
            'nom' => 'Martin',
            'prenom' => 'Marie',
            'telephone' => '0602020202',
            'email' => 'secretaire@medilab.com',
            'role' => 'Secrétaire',
            'fonction' => 'Secrétaire Médicale',
            'password' => Hash::make('password'),
        ]);

        // Pharmacien
        Employe::create([
            'nom' => 'Dubois',
            'prenom' => 'Pierre',
            'telephone' => '0603030303',
            'email' => 'pharmacien@medilab.com',
            'role' => 'Pharmacien',
            'fonction' => 'Pharmacien',
            'password' => Hash::make('password'),
        ]);
    }
}

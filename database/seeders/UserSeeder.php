<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Super Administrador (Tú)
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@app.com',
            'password' => Hash::make('password'), // Cambia esto en producción
            'role' => User::ROLE_SUPERADMIN,
            'email_verified_at' => now(),
        ]);

        // 2. Administrador (Director/a)
        User::create([
            'name' => 'Admin Colegio',
            'email' => 'admin@app.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);

        // 3. Docente
        User::create([
            'name' => 'Docente Ejemplo',
            'email' => 'docente@app.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_DOCENTE,
            'email_verified_at' => now(),
        ]);

        // 4. Alumno
        User::create([
            'name' => 'Alumno Ejemplo',
            'email' => 'alumno@app.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ALUMNO,
            'email_verified_at' => now(),
        ]);
    }
}
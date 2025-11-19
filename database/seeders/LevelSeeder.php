<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Level::create([
            'title' => 'Sumas Básicas',
            'description' => 'Aprende a sumar números de una cifra.',
            'difficulty' => 1,
            'operation_type' => 'addition',
        ]);
        Level::create([
            'title' => 'Restas Básicas',
            'description' => 'Aprende a restar números de una cifra.',
            'difficulty' => 1,
            'operation_type' => 'subtraction',
        ]);
        Level::create([
            'title' => 'Tabla del 2',
            'description' => 'Practica la tabla de multiplicar del 2.',
            'difficulty' => 2,
            'operation_type' => 'multiplication',
        ]);
    }
}

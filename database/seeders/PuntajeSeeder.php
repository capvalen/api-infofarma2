<?php

namespace Database\Seeders;

use App\Models\Puntaje;
use Illuminate\Database\Seeder;

class PuntajeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Puntaje::create([
            'cliente_id' => 1,
            'puntos' => 10,
            'fecha' => now(),
            'venta_id' => 1,
            'activo' => true
        ]);

        Puntaje::create([
            'cliente_id' => 1,
            'puntos' => 5,
            'fecha' => now(),
            'venta_id' => 2,
            'activo' => true
        ]);

        Puntaje::create([
            'cliente_id' => 2,
            'puntos' => 20,
            'fecha' => now(),
            'venta_id' => 3,
            'activo' => true
        ]);
    }
}

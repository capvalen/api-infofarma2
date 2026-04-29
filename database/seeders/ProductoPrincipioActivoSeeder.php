<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductoPrincipioActivoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = \App\Models\Producto::all();
        $principios = \App\Models\PrincipioActivo::all();

        // Asignar principios activos a productos
        $productoPrincipios = [
            [$productos[0], $principios[0]],  // Ibuprofeno -> Ibuprofeno
            [$productos[1], $principios[1]],  // Paracetamol -> Paracetamol
            [$productos[2], $principios[2]],  // Amoxicilina -> Amoxicilina
            [$productos[3], $principios[3]],  // Omeprazol -> Omeprazol
            [$productos[4], $principios[4]],  // Loratadina -> Loratadina
        ];

        foreach ($productoPrincipios as $asignacion) {
            \App\Models\ProductoPrincipioActivo::create([
                'producto_id' => $asignacion[0]->id,
                'principio_activo_id' => $asignacion[1]->id
            ]);
        }
    }
}

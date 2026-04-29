<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Propiedad;

class PropiedadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Propiedad::create([
            'nombre' => 'comercial',
            'activo' => true
        ]);
        Propiedad::create([
            'nombre' => 'controlado',
            'activo' => true
        ]);
        Propiedad::create([
            'nombre' => 'genérico',
            'activo' => true
        ]);

        Propiedad::create([
            'nombre' => 'importado',
            'activo' => true
        ]);
        Propiedad::create([
            'nombre' => 'nacional',
            'activo' => true
        ]);
				Propiedad::create([
            'nombre' => 'bonificación',
            'activo' => true
        ]);
				Propiedad::create([
            'nombre' => 'promoción',
            'activo' => true
        ]);

    }
}
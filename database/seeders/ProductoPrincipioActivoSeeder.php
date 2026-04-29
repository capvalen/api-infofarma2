<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
            ['producto_id' => $productos[0]->id, 'principio_activo_id' => $principios[0]->id],
            ['producto_id' => $productos[1]->id, 'principio_activo_id' => $principios[1]->id],
            ['producto_id' => $productos[2]->id, 'principio_activo_id' => $principios[2]->id],
            ['producto_id' => $productos[3]->id, 'principio_activo_id' => $principios[3]->id],
            ['producto_id' => $productos[4]->id, 'principio_activo_id' => $principios[4]->id],
        ];

        DB::table('producto_principio_activo')->insert($productoPrincipios);
    }
}

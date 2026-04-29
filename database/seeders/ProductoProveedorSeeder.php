<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoProveedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('producto_proveedor')->insert([
            ['producto_id' => 1, 'proveedor_id' => 1],
            ['producto_id' => 2, 'proveedor_id' => 1],
            ['producto_id' => 3, 'proveedor_id' => 2],
            ['producto_id' => 4, 'proveedor_id' => 3],
            ['producto_id' => 5, 'proveedor_id' => 3],
        ]);
    }
}

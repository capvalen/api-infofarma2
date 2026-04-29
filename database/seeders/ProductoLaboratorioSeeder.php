<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoLaboratorioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('producto_laboratorio')->insert([
            ['producto_id' => 1, 'laboratorio_id' => 1],
            ['producto_id' => 2, 'laboratorio_id' => 1],
            ['producto_id' => 3, 'laboratorio_id' => 2],
            ['producto_id' => 4, 'laboratorio_id' => 3],
            ['producto_id' => 5, 'laboratorio_id' => 3],
        ]);
    }
}

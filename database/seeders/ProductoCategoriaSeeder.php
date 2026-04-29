<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoCategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('producto_categoria')->insert([
            ['producto_id' => 1, 'categoria_id' => 1], // Ibuprofeno -> Analgésicos
            ['producto_id' => 1, 'categoria_id' => 3], // Ibuprofeno -> Antiinflamatorios
            ['producto_id' => 2, 'categoria_id' => 1], // Paracetamol -> Analgésicos
            ['producto_id' => 3, 'categoria_id' => 2], // Amoxicilina -> Antibióticos
            ['producto_id' => 4, 'categoria_id' => 5], // Omeprazol -> Vitaminas (ejemplo)
        ]);
    }
}

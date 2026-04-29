<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::create([
            'categoria' => 'Analgésicos',
            'activo' => true
        ]);

        Categoria::create([
            'categoria' => 'Antibióticos',
            'activo' => true
        ]);

        Categoria::create([
            'categoria' => 'Antiinflamatorios',
            'activo' => true
        ]);

        Categoria::create([
            'categoria' => 'Antihipertensivos',
            'activo' => true
        ]);

        Categoria::create([
            'categoria' => 'Vitaminas',
            'activo' => true
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Moneda;

class MonedaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Moneda::create([
            'moneda' => 'Efectivo',
            'activo' => true
        ]);

        Moneda::create([
            'moneda' => 'Tarjeta',
            'activo' => true
        ]);
        Moneda::create([
            'moneda' => 'Depósito bancario',
            'activo' => true
        ]);
        Moneda::create([
            'moneda' => 'Yape',
            'activo' => true
        ]);
        Moneda::create([
            'moneda' => 'Plin',
            'activo' => true
        ]);
    }
}
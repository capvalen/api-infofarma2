<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variantes = \App\Models\ProductoVariante::all();

        foreach ($variantes as $variante) {
            Stock::create([
                'variante_id' => $variante->id,
                'cantidad' => rand(50, 200)
            ]);
        }
    }
}
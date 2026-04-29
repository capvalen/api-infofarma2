<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CodigoBarra;

class CodigoBarraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variantes = \App\Models\ProductoVariante::all();

        $codigos = [
            'IBUP40001', 'IBUP40002', 'IBUP40003',
            'PARA50001', 'PARA50002', 'PARA50003',
            'AMOX50001', 'AMOX50002', 'AMOX50003',
            'OMEP2001', 'OMEP2002', 'OMEP2003',
            'LORA1001', 'LORA1002', 'LORA1003'
        ];

        foreach ($variantes as $index => $variante) {
            if (isset($codigos[$index])) {
                CodigoBarra::create([
                    'producto_variante_id' => $variante->id,
                    'codigo' => $codigos[$index]
                ]);
            }
        }
    }
}
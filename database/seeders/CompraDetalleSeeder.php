<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompraDetalle;

class CompraDetalleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $compras = \App\Models\Compra::all();
        $variantes = \App\Models\ProductoVariante::all();

        foreach ($compras as $compra) {
            $cantidad = rand(15, 40);
            $varianteSelec = $variantes->random();

            CompraDetalle::create([
                'compra_id' => $compra->id,
                'producto_variante_id' => $varianteSelec->id,
                'cantidad' => $cantidad,
                'costo_unitario' => $varianteSelec->precio * 0.65, // 35% menos
                'igv' => 0.18,
                'subtotal' => $varianteSelec->precio * 0.65 * $cantidad,
                'fecha_vencimiento_lote' => now()->addMonths(rand(4, 18)),
                'nro_lote' => 'LT-' . strtoupper(\Illuminate\Support\Str::random(6))
            ]);
        }
    }
}
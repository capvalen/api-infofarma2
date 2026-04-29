<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VentaDetalle;

class VentaDetalleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ventas = \App\Models\Venta::all();
        $variantes = \App\Models\ProductoVariante::all();

        foreach ($ventas as $venta) {
            $cantidad = rand(2, 6);
            $varianteSelec = $variantes->random();

            VentaDetalle::create([
                'venta_id' => $venta->id,
                'producto_variante_id' => $varianteSelec->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $varianteSelec->precio,
                'igv' => 0.18,
                'subtotal' => $varianteSelec->precio * $cantidad,
                'costo_unitario' => $varianteSelec->precio * 0.85
            ]);
        }
    }
}
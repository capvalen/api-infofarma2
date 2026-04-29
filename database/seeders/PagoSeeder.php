<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pago;

class PagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ventas = \App\Models\Venta::where('estado_pago', 'pagado')->get();
        $compras = \App\Models\Compra::where('estado_pago', 'pagado')->get();

        // Pagos para ventas
        foreach ($ventas as $venta) {
            Pago::create([
                'venta_id' => $venta->id,
                'metodo' => ['efectivo', 'tarjeta', 'POS', 'yape', 'plin'][array_rand(['efectivo', 'tarjeta', 'POS', 'yape', 'plin'])],
                'monto' => $venta->total,
                'fecha_pago' => $venta->fecha,
                'referencia' => null,
                'pagable_id' => $venta->id,
                'pagable_type' => 'App\\Models\\Venta'
            ]);
        }

        // Pagos para compras
        foreach ($compras as $compra) {
            Pago::create([
                'venta_id' => null,
                'metodo' => ['efectivo', 'tarjeta', 'POS', 'yape', 'plin'][array_rand(['efectivo', 'tarjeta', 'POS', 'yape', 'plin'])],
                'monto' => $compra->total,
                'fecha_pago' => $compra->fecha,
                'referencia' => null,
                'pagable_id' => $compra->id,
                'pagable_type' => 'App\\Models\\Compra'
            ]);
        }
    }
}
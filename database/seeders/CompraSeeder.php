<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Compra;
use App\Models\CompraDetalle;

class CompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $proveedores = \App\Models\Proveedor::all();
        $usuarios = \App\Models\Usuario::whereNotIn('rol', ['admin'])->get();
        $variantes = \App\Models\ProductoVariante::all();

        // Crear 5 compras de ejemplo
        for ($i = 0; $i < 5; $i++) {
            $proveedor = $proveedores->random();
            $usuario = $usuarios->random();

            $compra = Compra::create([
                'tipo_comprobante' => $i % 2 == 0 ? 'factura' : 'boleta',
                'serie' => 'F001',
                'correlativo' => sprintf('%06d', 2000 + $i),
                'proveedor_id' => $proveedor->id,
                'usuario_id' => $usuario->id,
                'fecha' => now()->subDays(rand(1, 30)),
                'estado_pago' => 'pendiente',
                'descuento' => rand(0, 10) * 5,
                'subtotal' => 800.00 + ($i * 200),
                'igv' => 144.00 + ($i * 36),
                'total' => 944.00 + ($i * 236),
                'fecha_vencimiento_pago' => now()->addDays(15),
                'observacion' => $i % 2 == 0 ? 'Compra por lote especial' : null,
                'activo' => true
            ]);

            // Detalles de la compra
            for ($j = 0; $j < rand(2, 4); $j++) {
                $varianteSelec = $variantes->random();
                $cantidad = rand(10, 50);

                CompraDetalle::create([
                    'compra_id' => $compra->id,
                    'producto_variante_id' => $varianteSelec->id,
                    'cantidad' => $cantidad,
                    'costo_unitario' => $varianteSelec->precio * 0.7, // 30% menos
                    'igv' => 0.18,
                    'subtotal' => $varianteSelec->precio * 0.7 * $cantidad,
                    'fecha_vencimiento_lote' => now()->addMonths(rand(3, 12)),
                    'nro_lote' => 'LT-' . strtoupper(\Illuminate\Support\Str::random(8))
                ]);
            }
        }
    }
}
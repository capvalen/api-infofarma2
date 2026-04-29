<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Pago;

class VentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = \App\Models\Cliente::all();
        $usuarios = \App\Models\Usuario::whereNotIn('rol', ['admin'])->get();
        $variantes = \App\Models\ProductoVariante::all();

        // Crear 5 ventas de ejemplo
        for ($i = 0; $i < 5; $i++) {
            $cliente = $clientes->random();
            $usuario = $usuarios->random();

            $venta = Venta::create([
                'tipo_comprobante' => $i % 2 == 0 ? 'factura' : 'boleta',
                'serie' => 'F001',
                'correlativo' => sprintf('%06d', 1000 + $i),
                'cliente_id' => $cliente->id,
                'usuario_id' => $usuario->id,
                'fecha' => now()->subDays(rand(1, 15)),
                'estado_pago' => 'pagado',
                'descuento' => 0,
                'subtotal' => 250.00 + ($i * 50),
                'igv' => 45.00 + ($i * 9),
                'total' => 295.00 + ($i * 59),
                'observacion' => $i % 3 == 0 ? 'Venta al por mayor' : null,
                'activo' => true
            ]);

            // Detalles de la venta
            $cantidad = rand(2, 5);
            $varianteSelec = $variantes->random();

            VentaDetalle::create([
                'venta_id' => $venta->id,
                'producto_variante_id' => $varianteSelec->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $varianteSelec->precio,
                'igv' => 0.18,
                'subtotal' => $varianteSelec->precio * $cantidad,
                'costo_unitario' => $varianteSelec->precio * 0.8
            ]);

            // Pago asociado
            Pago::create([
                'venta_id' => $venta->id,
                'metodo' => ['efectivo', 'tarjeta', 'POS'][array_rand(['efectivo', 'tarjeta', 'POS'])],
                'monto' => $venta->total,
                'fecha_pago' => $venta->fecha,
                'referencia' => null,
								'pagable_type'=>'App\Models\Compra',
								'pagable_id' => 1
            ]);
        }
    }
}
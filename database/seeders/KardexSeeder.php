<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kardex;
use App\Models\Compra;
use App\Models\Venta;

class KardexSeeder extends Seeder
{
    public function run(): void
    {
        $variantes = \App\Models\ProductoVariante::with('stock')->get();
        $usuario = \App\Models\Usuario::where('rol', 'farmaceutico')->first();
        $proveedor = \App\Models\Proveedor::first();
        
        // Crear una compra de ejemplo para usar como origen
        $compraEjemplo = Compra::create([
            'proveedor_id' => $proveedor->id,
            'usuario_id' => $usuario->id,
            'fecha' => now(),
            'total' => 0,
        ]);
        
        foreach ($variantes as $variante) {
            $stockActual = $variante->stock->cantidad ?? 0;
            
            // Entrada por compra
            $cantidadCompra = 50;
            $costoUnitario = $variante->precio * 0.8;
            
            Kardex::create([
                'fecha_hora' => now()->subDays(rand(1, 30)),
                'producto_variante_id' => $variante->id,
                'tipo' => 'compra',
                'cantidad' => $cantidadCompra,
                'stock_anterior' => 0,
                'stock_posterior' => $cantidadCompra,
                'costo_unitario' => $costoUnitario,
                'costo_total' => $costoUnitario * $cantidadCompra,
                'origen_type' => Compra::class,
                'origen_id' => $compraEjemplo->id
            ]);
            
            // Salida por venta (si hay suficiente stock)
            $cantidadVenta = 10;
            if ($stockActual >= $cantidadVenta) {
                // Crear una venta de ejemplo
                $ventaEjemplo = Venta::create([
                    'usuario_id' => $usuario->id,
                    'fecha' => now(),
                    'total' => $variante->precio * $cantidadVenta,
                ]);
                
                Kardex::create([
                    'fecha_hora' => now()->subDays(rand(1, 15)),
                    'producto_variante_id' => $variante->id,
                    'tipo' => 'venta',
                    'cantidad' => $cantidadVenta,
                    'stock_anterior' => $stockActual,
                    'stock_posterior' => $stockActual - $cantidadVenta,
                    'costo_unitario' => $variante->precio,
                    'costo_total' => $variante->precio * $cantidadVenta,
                    'origen_type' => Venta::class,
                    'origen_id' => $ventaEjemplo->id
                ]);
            }
        }
    }
}
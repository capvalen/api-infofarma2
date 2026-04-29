<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductoVariante;
use App\Models\Stock;

class ProductoVarianteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = \App\Models\Producto::all();

        // Crear variantes para cada producto
        foreach ($productos as $producto) {
            // Variante tableta
            $variante = ProductoVariante::create([
                'producto_id' => $producto->id,
                'nombre' => 'Tableta',
                'factor_conversion' => 1,
                'unidad' => 'tableta',
                'precio' => 0.75,
                'gravado' => true
            ]);
            Stock::create([
                'variante_id' => $variante->id,
                'cantidad' => ($producto->stock * $variante->factor_conversion)
            ]);

            // Variante caja
            $variante = ProductoVariante::create([
                'producto_id' => $producto->id,
                'nombre' => 'Caja',
                'factor_conversion' => $producto->id % 2 == 0 ? 20 : 40, // Alternar entre presentaciones
                'unidad' => 'caja',
                'precio' => 15.00,
                'gravado' => true
            ]);
            Stock::create([
                'variante_id' => $variante->id,
                'cantidad' => ($producto->stock * $variante->factor_conversion / 10)
            ]);
        }

        // Variante adicional especial para Amoxicilina (blister)
        $amoxicilina = \App\Models\Producto::where('nombre', 'Amoxicilina 500mg')->first();
        if ($amoxicilina) {
            $variante = ProductoVariante::create([
                'producto_id' => $amoxicilina->id,
                'nombre' => 'Blister x 12',
                'factor_conversion' => 1,
                'unidad' => 'blister',
                'precio' => 2.50,
                'gravado' => true
            ]);
            Stock::create([
                'variante_id' => $variante->id,
                'cantidad' => 50
            ]);
        }
    }
}
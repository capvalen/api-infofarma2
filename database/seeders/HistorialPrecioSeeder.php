<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HistorialPrecio;

class HistorialPrecioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variantes = \App\Models\ProductoVariante::all();
        $usuario = \App\Models\Usuario::where('rol', 'admin')->first();

        foreach ($variantes as $variante) {
            HistorialPrecio::create([
                'producto_variante_id' => $variante->id,
                'precio' => $variante->precio,
                'fecha' => now(),
                'usuario_id' => $usuario ? $usuario->id : 1
            ]);
        }
    }
}
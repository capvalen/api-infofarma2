<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Ibuprofeno 400mg',
            'stock' => 150,
            'stock_minimo' => 20,
            'alerta_minimo' => true,
            'porcentaje' => 12.50,
						'perecible' => true,
            'supervisado' => false,
            'observaciones' => 'Disponible en caja por 40 unidades'
        ]);

        Producto::create([
            'nombre' => 'Paracetamol 500mg',
            'stock' => 450,
            'stock_minimo' => 50,
            'alerta_minimo' => true,
            'porcentaje' => 15.25,
            'perecible' => false,
            'supervisado' => false,
            'observaciones' => 'Presentación tableta x 20'
        ]);

        Producto::create([
            'nombre' => 'Amoxicilina 500mg',
            'stock' => 75,
            'stock_minimo' => 10,
            'alerta_minimo' => true,
            'porcentaje' => 18.75,
            'perecible' => true,
            'supervisado' => true,
            'observaciones' => 'Controlado. Caja x 12 capsulas'
        ]);

        Producto::create([
            'nombre' => 'Omeprazol 20mg',
            'stock' => 200,
            'stock_minimo' => 30,
            'alerta_minimo' => true,
            'porcentaje' => 22.50,
            'perecible' => true,
            'supervisado' => false,
            'observaciones' => 'Genérico disponible'
        ]);

        Producto::create([
            'nombre' => 'Loratadina 10mg',
            'stock' => 180,
            'stock_minimo' => 25,
            'alerta_minimo' => false,
            'porcentaje' => 8.30,
            'perecible' => false,
            'supervisado' => false,
            'observaciones' => null
        ]);
    }
}
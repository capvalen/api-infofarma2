<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proveedor;

class ProveedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Proveedor::create([
            'razonsocial' => 'Distribuidora Farma Perú',
            'ruc' => '10192837465',
            'direccion' => 'Av. Circunvalación 123, Lima',
            'contacto' => 'Pedro Martínez',
            'celular' => '911223344',
            'correo' => 'pedro@distfarma.com',
            'activo' => true
        ]);

        Proveedor::create([
            'razonsocial' => 'Medicamentos del Norte',
            'ruc' => '20293847564',
            'direccion' => 'Calle Salud 456, Trujillo',
            'contacto' => 'Lucía Rojas',
            'celular' => '922334455',
            'correo' => 'lucia@mednorte.com',
            'activo' => true
        ]);

        Proveedor::create([
            'razonsocial' => 'Droguerías Unidas',
            'ruc' => '30394857657',
            'direccion' => 'Av. Principal 789, Arequipa',
            'contacto' => 'Jorge Silva',
            'celular' => '933445566',
            'correo' => 'jorge@drogunidas.com',
            'activo' => true
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empresa;

class EmpresaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Empresa::create([
            'clave' => 'nombre_empresa',
            'valor' => 'Farmacia InfoFarma S.A.C.'
        ]);

        Empresa::create([
            'clave' => 'ruc',
            'valor' => '12345678901'
        ]);

        Empresa::create([
            'clave' => 'direccion',
            'valor' => 'Av. Principal 123, Lima, Perú'
        ]);

        Empresa::create([
            'clave' => 'telefono',
            'valor' => '987654321'
        ]);

        Empresa::create([
            'clave' => 'correo',
            'valor' => 'info@infofarma.com'
        ]);
    }
}
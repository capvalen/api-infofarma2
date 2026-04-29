<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laboratorio;

class LaboratorioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Laboratorio::create([
            'laboratorio' => 'Laboratorio ABC',
            'ruc' => '1122334455',
            'direccion' => 'Av. Industrial 456, Lima',
            'contacto' => 'Juan Pérez',
            'celular' => '987654321',
            'correo' => 'contacto@abc.com',
            'activo' => true
        ]);

        Laboratorio::create([
            'laboratorio' => 'Laboratorio Pharma',
            'ruc' => '2233445566',
            'direccion' => 'Calle Salud 789, Callao',
            'contacto' => 'Ana López',
            'celular' => '912345678',
            'correo' => 'ana@pharma.com',
            'activo' => true
        ]);

        Laboratorio::create([
            'laboratorio' => 'Laboratorio Natural',
            'ruc' => '3344556677',
            'direccion' => 'Jr. Herbal 101, Miraflores',
            'contacto' => 'Carlos Gutiérrez',
            'celular' => '923456789',
            'correo' => 'carlos@natural.com',
            'activo' => true
        ]);
    }
}
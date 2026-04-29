<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
			Cliente::create([
            'razon' => 'Cliente Final',
            'ruc' => null,
            'direccion' => null,
            'puntaje' => 0,
            'puntaje_total' => 0,
            'activo' => true
        ]);
        Cliente::create([
            'razon' => 'Juan Pérez Mendoza',
            'ruc' => '10452346789',
            'direccion' => 'Jr. Los Claveles 123, Lima',
            'puntaje' => 250,
            'puntaje_total' => 1000,
            'activo' => true
        ]);

        Cliente::create([
            'razon' => 'Farmacia San Vicente',
            'ruc' => '20563478901',
            'direccion' => 'Av. Salud 456, Callao',
            'puntaje' => 400,
            'puntaje_total' => 2000,
            'activo' => true
        ]);

        Cliente::create([
            'razon' => 'Esther García Rodríguez',
            'ruc' => '10789012345',
            'direccion' => 'Calle Las Orquídeas 789, Miraflores',
            'puntaje' => 150,
            'puntaje_total' => 800,
            'activo' => true
        ]);

        Cliente::create([
            'razon' => 'Centro Médico San Juan',
            'ruc' => '20123456789',
            'direccion' => 'Av. Medical 101, Arequipa',
            'puntaje' => 600,
            'puntaje_total' => 3000,
            'activo' => true
        ]);

        
    }
}
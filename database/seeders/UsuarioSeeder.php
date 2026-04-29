<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Usuario::create([
            'nombre' => 'Administrador Principal',
            'username' => 'cpariona',
            'password' => Hash::make('nus'),
            'rol' => 'admin',
            'activo' => true
        ]);

        Usuario::create([
            'nombre' => 'Juan Pérez',
            'username' => 'farmaceutico1',
            'password' => Hash::make('pass123'),
            'rol' => 'farmaceutico',
            'activo' => true
        ]);

        Usuario::create([
            'nombre' => 'María López',
            'username' => 'tecnico1',
            'password' => Hash::make('tecnico123'),
            'rol' => 'tecnico',
            'activo' => true
        ]);

        Usuario::create([
            'nombre' => 'Carlos Sánchez',
            'username' => 'cajero1',
            'password' => Hash::make('cajero123'),
            'rol' => 'cajero',
            'activo' => true
        ]);
    }
}
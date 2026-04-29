<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Caja;
use App\Models\CajaDetalle;

class CajaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuario = \App\Models\Usuario::where('rol', 'cajero')->first();

        if ($usuario) {
            // Caja abierta
            $cajaAbierta = Caja::create([
                'usuario_id' => $usuario->id,
                'fecha_apertura' => now()->subDays(5),
                'fecha_cierre' => null,
                'monto_inicial' => 1000.00,
                'monto_final' => 8500.50,
                'estado' => 'abierta',
                'observaciones' => 'Caja de apertura matutina',
                'activo' => true
            ]);

            // Caja cerrada
            $cajaCerrada = Caja::create([
                'usuario_id' => $usuario->id,
                'fecha_apertura' => now()->subDays(10),
                'fecha_cierre' => now()->subDays(9),
                'monto_inicial' => 500.00,
                'monto_final' => 4850.75,
                'estado' => 'cerrada',
                'observaciones' => 'Cierre nocturno',
                'activo' => false
            ]);

            // Detalles para caja abierta
            CajaDetalle::create([
                'caja_id' => $cajaAbierta->id,
                'tipo' => 'ingreso',
                'monto' => 500.00,
                'concepto' => 'Apertura de caja',
                'fecha' => $cajaAbierta->fecha_apertura,
                'comprobante_pago' => null,
                'serie' => null,
                'venta_id' => null,
                'observaciones' => null,
                'proveedor_id' => null,
                'metodo_pago' => 'efectivo',
                'activo' => true
            ]);

            // Detalles para caja cerrada
            CajaDetalle::create([
                'caja_id' => $cajaCerrada->id,
                'tipo' => 'egreso',
                'monto' => 150.25,
                'concepto' => 'Retiro para gastos menores',
                'fecha' => $cajaCerrada->fecha_cierre,
                'comprobante_pago' => 'EGR-001',
                'serie' => null,
                'venta_id' => null,
                'observaciones' => 'Gastos operativos',
                'proveedor_id' => null,
                'metodo_pago' => 'efectivo',
                'activo' => true
            ]);
        }
    }
}
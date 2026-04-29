<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 
        $this->call([
            MonedaSeeder::class,
            EmpresaSeeder::class,
            LaboratorioSeeder::class,
            ProveedorSeeder::class,
            CategoriaSeeder::class,
            UsuarioSeeder::class,
            ClienteSeeder::class,
            PropiedadSeeder::class,
            PrincipioActivoSeeder::class,
            ProductoSeeder::class,
            ProductoVarianteSeeder::class,
            ProductoPrincipioActivoSeeder::class,
            StockSeeder::class,
            CodigoBarraSeeder::class,
            HistorialPrecioSeeder::class,
            KardexSeeder::class,
            CajaSeeder::class,
            VentaSeeder::class,
            VentaDetalleSeeder::class,
            CompraSeeder::class,
            CompraDetalleSeeder::class,
            PagoSeeder::class,
            ProductoCategoriaSeeder::class,
            ProductoPropiedadSeeder::class,
            ProductoLaboratorioSeeder::class,
            ProductoProveedorSeeder::class,
            PuntajeSeeder::class
        ]);
    }
}
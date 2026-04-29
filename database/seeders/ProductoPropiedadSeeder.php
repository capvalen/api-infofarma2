<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductoPropiedad;

class ProductoPropiedadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProductoPropiedad::create(['producto_id'=>2, 'propiedad_id'=> 2]);
        ProductoPropiedad::create(['producto_id'=>3, 'propiedad_id'=> 5]);
        ProductoPropiedad::create(['producto_id'=>1, 'propiedad_id'=> 6]);
        ProductoPropiedad::create(['producto_id'=>1, 'propiedad_id'=> 2]);
        ProductoPropiedad::create(['producto_id'=>1, 'propiedad_id'=> 4]);
        ProductoPropiedad::create(['producto_id'=>4, 'propiedad_id'=> 2]);
    }
}

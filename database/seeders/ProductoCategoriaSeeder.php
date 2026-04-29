<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductoCategoria;

class ProductoCategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProductoCategoria::create( [ 'producto_id'=>1, 'categoria_id'=>5]);
        ProductoCategoria::create( [ 'producto_id'=>1, 'categoria_id'=>5]);
        ProductoCategoria::create( [ 'producto_id'=>1, 'categoria_id'=>5]);
        ProductoCategoria::create( [ 'producto_id'=>1, 'categoria_id'=>3]);
        ProductoCategoria::create( [ 'producto_id'=>2, 'categoria_id'=>1]);
        ProductoCategoria::create( [ 'producto_id'=>3, 'categoria_id'=>2]);
        ProductoCategoria::create( [ 'producto_id'=>4, 'categoria_id'=>5]);
        ProductoCategoria::create( [ 'producto_id'=>5, 'categoria_id'=>1]);
    }
}

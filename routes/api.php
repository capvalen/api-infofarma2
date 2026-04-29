<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonedaController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\LaboratorioController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PropiedadController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProductoVarianteController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\CodigoBarraController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\PagoController;
use App\Models\ProductoVariante;

Route::apiResource('monedas', MonedaController::class); //ok
Route::apiResource('empresa', EmpresaController::class)->except(['store', 'update', 'destroy']); //ok
Route::apiResource('laboratorios', LaboratorioController::class); //ok
Route::apiResource('proveedores', ProveedorController::class)->parameters([ 'proveedores' => 'proveedor' ]); //ok
Route::apiResource('categorias', CategoriaController::class); //ok
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('clientes', ClienteController::class); //ok
Route::apiResource('propiedades', PropiedadController::class)->parameters([ 'propiedades' => 'propiedad' ]);
Route::apiResource('productos', ProductoController::class);
Route::apiResource('variantes', ProductoVarianteController::class);
Route::apiResource('stock', StockController::class);
Route::apiResource('codigos-barra', CodigoBarraController::class);
Route::apiResource('ventas', VentaController::class);
Route::apiResource('compras', CompraController::class);
Route::apiResource('pagos', PagoController::class);
Route::post('productos/{producto}/variantes', [ProductoVarianteController::class, 'store']);

//Extras:
Route::post('/productos/{producto}/attach-categoria/{categoria}', [ProductoController::class, 'attachCategoria']);
Route::post('/productos/{producto}/detach-categoria/{categoria}', [ProductoController::class, 'detachCategoria']);
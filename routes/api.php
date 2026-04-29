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

Route::apiResource('monedas', MonedaController::class); //ok
Route::apiResource('empresas', EmpresaController::class);
Route::apiResource('laboratorios', LaboratorioController::class);
Route::apiResource('proveedores', ProveedorController::class);
Route::apiResource('categorias', CategoriaController::class);
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('clientes', ClienteController::class); //ok
Route::apiResource('propiedades', PropiedadController::class);
Route::apiResource('productos', ProductoController::class);
Route::apiResource('variantes', ProductoVarianteController::class);
Route::apiResource('stock', StockController::class);
Route::apiResource('codigos-barra', CodigoBarraController::class);
Route::apiResource('ventas', VentaController::class);
Route::apiResource('compras', CompraController::class);
Route::apiResource('pagos', PagoController::class);
<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Producto::with(['variantes', 'propiedades', 'proveedores', 'laboratorios', 'categorias', 'principiosActivos'])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'stock' => 'integer|min:0',
            'stock_minimo' => 'integer|min:0',
            'alerta_minimo' => 'boolean',
            'porcentaje' => 'numeric|min:0',
            'alerta_vencimiento' => 'integer|min:0',
            'supervisado' => 'boolean',
            'observaciones' => 'nullable|string'
        ]);

        return Producto::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return $producto->load(['variantes', 'propiedades', 'proveedores', 'laboratorios', 'categorias', 'principiosActivos']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'stock' => 'sometimes|integer|min:0',
            'stock_minimo' => 'sometimes|integer|min:0',
            'alerta_minimo' => 'sometimes|boolean',
            'porcentaje' => 'sometimes|numeric|min:0',
            'alerta_vencimiento' => 'sometimes|integer|min:0',
            'supervisado' => 'sometimes|boolean',
            'observaciones' => 'nullable|string'
        ]);

        $producto->update($validated);
        return $producto;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return response()->noContent();
    }
}
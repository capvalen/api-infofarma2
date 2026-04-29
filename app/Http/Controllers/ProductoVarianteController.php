<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;

class ProductoVarianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ProductoVariante::with(['producto', 'stock', 'codigoBarra'])
            ->orderBy('id', 'desc');

        if ($request->has('todos')) {
            return $query->get();
        } else {
            return $query->limit(50)->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'nullable|string|max:100',
            'factor_conversion' => 'integer|min:1',
            'unidad' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'gravado' => 'boolean'
        ]);

        $variante = $producto->variantes()->create($validated);

        return $variante->load(['producto', 'stock' => function($query) use ($variante) {
            $query->where('variante_id', $variante->id);
        }, 'codigoBarra'])->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductoVariante $variante)
    {
        return $variante->load(['producto', 'stock' => function($query) use ($variante) {
            $query->where('variante_id', $variante->id);
        }, 'codigoBarra']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductoVariante $variante)
    {
        $validated = $request->validate([
            'producto_id' => 'sometimes|exists:productos,id',
            'nombre' => 'nullable|string|max:100',
            'factor_conversion' => 'sometimes|integer|min:1',
            'unidad' => 'sometimes|string|max:50',
            'precio' => 'sometimes|numeric|min:0',
            'gravado' => 'sometimes|boolean'
        ]);

        $variante->update($validated);
        
        if ($request->has('cantidad')) {
            $variante->stock()->update(['cantidad' => $request->cantidad]);
        }

        return $variante->load(['producto', 'stock' => function($query) use ($variante) {
            $query->where('variante_id', $variante->id);
        }, 'codigoBarra']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductoVariante $variante)
    {
        $variante->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
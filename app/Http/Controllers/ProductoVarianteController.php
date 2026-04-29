<?php

namespace App\Http\Controllers;

use App\Models\ProductoVariante;
use Illuminate\Http\Request;

class ProductoVarianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ProductoVariante::with(['producto', 'stock', 'codigoBarra'])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'nombre' => 'nullable|string|max:100',
            'factor_conversion' => 'integer|min:1',
            'unidad' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'gravado' => 'boolean'
        ]);

        $variante = ProductoVariante::create($validated);

        if ($request->has('cantidad')) {
            $variante->stock()->create(['cantidad' => $request->cantidad]);
        }

        return $variante->load(['producto', 'stock' => function($query) use ($variante) {
            $query->where('variante_id', $variante->id);
        }, 'codigoBarra']);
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
        $variante->delete();
        return response()->noContent();
    }
}
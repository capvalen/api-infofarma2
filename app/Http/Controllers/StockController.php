<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Stock::with('variante')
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'variante_id' => 'required|exists:producto_variantes,id',
            'cantidad' => 'required|integer'
        ]);

        $stock = Stock::firstOrCreate(
            ['variante_id' => $validated['variante_id']],
            $validated
        );

        return $stock->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(Stock $stock)
    {
        return $stock->load('variante');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stock $stock)
    {
        $validated = $request->validate([
            'cantidad' => 'sometimes|integer'
        ]);

        $stock->update($validated);
        return $stock->load('variante');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stock $stock)
    {
        $stock->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
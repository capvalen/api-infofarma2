<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Stock::with('variante')->get();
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

        return Stock::create($validated);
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
        $stock->delete();
        return response()->noContent();
    }
}
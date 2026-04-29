<?php

namespace App\Http\Controllers;

use App\Models\CodigoBarra;
use Illuminate\Http\Request;

class CodigoBarraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CodigoBarra::with('variante')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'producto_variante_id' => 'required|exists:producto_variantes,id',
            'codigo' => 'required|string|max:50|unique:codigos_barra'
        ]);

        return CodigoBarra::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(CodigoBarra $codigoBarra)
    {
        return $codigoBarra->load('variante');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CodigoBarra $codigoBarra)
    {
        $validated = $request->validate([
            'codigo' => 'sometimes|string|max:50|unique:codigos_barra,codigo,' . $codigoBarra->id
        ]);

        $codigoBarra->update($validated);
        return $codigoBarra->load('variante');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CodigoBarra $codigoBarra)
    {
        $codigoBarra->delete();
        return response()->noContent();
    }
}
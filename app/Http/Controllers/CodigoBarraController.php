<?php

namespace App\Http\Controllers;

use App\Models\CodigoBarra;
use Illuminate\Http\Request;

class CodigoBarraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CodigoBarra::with('variante')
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
            'producto_variante_id' => 'required|exists:producto_variantes,id',
            'codigo' => 'required|string|max:50|unique:codigos_barra'
        ]);

        $codigoBarra = CodigoBarra::firstOrCreate(
            ['codigo' => $validated['codigo']],
            $validated
        );

        return $codigoBarra->refresh();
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
        $codigoBarra->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
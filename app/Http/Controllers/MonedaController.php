<?php

namespace App\Http\Controllers;

use App\Models\Moneda;
use Illuminate\Http\Request;

class MonedaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Moneda::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'moneda' => 'required|string|max:50',
            'activo' => 'boolean'
        ]);

        return Moneda::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Moneda $moneda)
    {
        return $moneda;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Moneda $moneda)
    {
        $validated = $request->validate([
            'moneda' => 'sometimes|string|max:50',
            'activo' => 'boolean'
        ]);

        $moneda->update($validated);
        return $moneda;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Moneda $moneda)
    {
        /* $moneda->delete();
        return response()->noContent(); */
				$moneda->update([ 'activo' => 0 ]);
        return response('Contenido deshabilitado');
				
    }
}
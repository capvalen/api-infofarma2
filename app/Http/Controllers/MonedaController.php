<?php

namespace App\Http\Controllers;

use App\Models\Moneda;
use Illuminate\Http\Request;

class MonedaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('todos')) {
            return Moneda::orderBy('id', 'desc')->get();
        } else {
            return Moneda::limit(50)->orderBy('id', 'desc')->get();
        }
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

        $moneda = Moneda::firstOrCreate(
            ['moneda' => $validated['moneda']],
            $validated
        );

        return $moneda->refresh();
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
        $moneda->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
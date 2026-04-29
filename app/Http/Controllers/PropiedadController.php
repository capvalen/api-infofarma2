<?php

namespace App\Http\Controllers;

use App\Models\Propiedad;
use Illuminate\Http\Request;

class PropiedadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('todos')) {
            return Propiedad::orderBy('id', 'desc')->get();
        } else {
            return Propiedad::limit(50)->orderBy('id', 'desc')->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'activo' => 'boolean'
        ]);

        $propiedad = Propiedad::firstOrCreate(
            ['nombre' => $validated['nombre']],
            $validated
        );

        return $propiedad->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(Propiedad $propiedad)
    {
        return $propiedad;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Propiedad $propiedad)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'activo' => 'sometimes|boolean'
        ]);

        $propiedad->update($validated);
        return $propiedad;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Propiedad $propiedad)
    {
        $propiedad->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
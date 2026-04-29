<?php

namespace App\Http\Controllers;

use App\Models\Propiedad;
use Illuminate\Http\Request;

class PropiedadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Propiedad::all();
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

        return Propiedad::create($validated);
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
        $propiedad->delete();
        return response()->noContent();
    }
}
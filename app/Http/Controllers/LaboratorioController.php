<?php

namespace App\Http\Controllers;

use App\Models\Laboratorio;
use Illuminate\Http\Request;

class LaboratorioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Laboratorio::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'laboratorio' => 'required|string|max:100',
            'ruc' => 'required|string|max:20|unique:laboratorios',
            'direccion' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:100',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|string|max:100|email',
            'activo' => 'boolean'
        ]);

        return Laboratorio::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Laboratorio $laboratorio)
    {
        return $laboratorio;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Laboratorio $laboratorio)
    {
        $validated = $request->validate([
            'laboratorio' => 'sometimes|string|max:100',
            'ruc' => 'sometimes|string|max:20|unique:laboratorios,ruc,' . $laboratorio->id,
            'direccion' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:100',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|string|max:100|email',
            'activo' => 'boolean'
        ]);

        $laboratorio->update($validated);
        return $laboratorio;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laboratorio $laboratorio)
    {
        $laboratorio->delete();
        return response()->noContent();
    }
}
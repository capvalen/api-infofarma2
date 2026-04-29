<?php

namespace App\Http\Controllers;

use App\Models\Laboratorio;
use Illuminate\Http\Request;

class LaboratorioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('todos')) {
            return Laboratorio::orderBy('id', 'desc')->get();
        } else {
            return Laboratorio::limit(50)->orderBy('id', 'desc')->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'laboratorio' => 'required|string|max:100',
            'ruc' => 'nullable|string|max:20|unique:laboratorios',
            'direccion' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:100',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|string|max:100|email',
            'activo' => 'boolean'
        ]);

        if (empty($validated['ruc'])) {
            return Laboratorio::create($validated);
        }

        $laboratorio = Laboratorio::firstOrCreate(
            ['ruc' => $validated['ruc']],
            $validated
        );

        return $laboratorio->refresh();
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
            'ruc' => 'nullable|string|max:20|unique:laboratorios,ruc,' . $laboratorio->id,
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
        $laboratorio->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('todos')) {
            return Empresa::orderBy('id', 'desc')->get();
        } else {
            return Empresa::limit(50)->orderBy('id', 'desc')->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'clave' => 'required|string|max:100',
            'valor' => 'required|string'
        ]);

        return Empresa::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Empresa $empresa)
    {
        return $empresa;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empresa $empresa)
    {
        $validated = $request->validate([
            'clave' => 'sometimes|string|max:100',
            'valor' => 'sometimes|string'
        ]);

        $empresa->update($validated);
        return $empresa;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empresa $empresa)
    {
        $empresa->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
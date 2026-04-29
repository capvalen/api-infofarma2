<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('todos')) {
            return Categoria::orderBy('id', 'desc')->get();
        } else {
            return Categoria::limit(50)->orderBy('id', 'desc')->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoria' => 'required|string|max:100',
            'activo' => 'boolean'
        ]);

        $categoria = Categoria::firstOrCreate(
            ['categoria' => $validated['categoria']],
            $validated
        );

        return $categoria->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        return $categoria;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'categoria' => 'sometimes|string|max:100',
            'activo' => 'sometimes|boolean'
        ]);

        $categoria->update($validated);
        return $categoria;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
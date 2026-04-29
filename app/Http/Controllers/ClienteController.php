<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->has('todos')){
            return Cliente::orderBy('id', 'desc')->get();
        }else{
            return Cliente::limit(50)->orderBy('id', 'desc')->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'razon' => 'required|string|max:100',
            'ruc' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'puntaje' => 'integer|min:0',
            'puntaje_total' => 'integer|min:0',
            'activo' => 'boolean'
        ]);
				

        $cliente = Cliente::firstOrCreate(
					['ruc' => $validated['ruc']], // Condición para buscar
					$validated
				);
				return $cliente->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        // $cliente = Cliente::find($id);
        // return $cliente ?? [];
        return $cliente;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'razon' => 'sometimes|string|max:100',
            'ruc' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'puntaje' => 'sometimes|integer|min:0',
            'puntaje_total' => 'sometimes|integer|min:0',
            'activo' => 'sometimes|boolean'
        ]);

        $cliente->update($validated);
        return $cliente;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        $cliente->update([
					'activo' => 0
				]);
        return response('Contenido deshabilitado');
    }
}
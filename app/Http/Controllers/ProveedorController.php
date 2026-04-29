<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Proveedor::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'razonsocial' => 'required|string|max:100',
            'ruc' => 'required|string|max:20|unique:proveedores',
            'direccion' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:100',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|string|max:100|email',
            'activo' => 'boolean'
        ]);

        return Proveedor::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Proveedor $proveedor)
    {
        return $proveedor;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'razonsocial' => 'sometimes|string|max:100',
            'ruc' => 'sometimes|string|max:20|unique:proveedores,ruc,' . $proveedor->id,
            'direccion' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:100',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|string|max:100|email',
            'activo' => 'sometimes|boolean'
        ]);

        $proveedor->update($validated);
        return $proveedor;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();
        return response()->noContent();
    }
}
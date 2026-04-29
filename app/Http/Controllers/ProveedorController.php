<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->has('todos')){
            return Proveedor::orderBy('id', 'desc')->get();
        }else{
            return Proveedor::limit(50)->orderBy('id', 'desc')->get();
        }
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'razonsocial' => 'required|string|max:100',
            'ruc' => 'nullable|string|max:20|unique:proveedores',
            'direccion' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:100',
            'celular' => 'nullable|string|max:20',
            'correo' => 'nullable|string|max:100|email',
            'activo' => 'boolean'
        ]);
        
        if (empty($validated['ruc'])) {
            return Proveedor::create($validated);
        }

         $proveedor = Proveedor::firstOrCreate(
            ['ruc' => $validated['ruc']], // Condición para buscar
            $validated
        );
        return $proveedor->refresh();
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
            'ruc' => 'nullable|string|max:20|unique:proveedores,ruc,' . $proveedor->id,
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
        $proveedor->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
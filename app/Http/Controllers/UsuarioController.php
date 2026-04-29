<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('todos')) {
            return Usuario::orderBy('id', 'desc')->get();
        } else {
            return Usuario::limit(50)->orderBy('id', 'desc')->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:usuarios',
            'password' => 'required|string|min:8',
            'rol' => 'required|in:admin,farmaceutico,tecnico,cajero',
            'activo' => 'boolean'
        ]);

        $validated['password'] = Hash::make($validated['password']);
        
        $usuario = Usuario::firstOrCreate(
            ['username' => $validated['username']],
            $validated
        );

        return $usuario->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuario $usuario)
    {
        return $usuario;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Usuario $usuario)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'username' => 'sometimes|string|max:50|unique:usuarios,username,' . $usuario->id,
            'password' => 'sometimes|string|min:8',
            'rol' => 'sometimes|in:admin,farmaceutico,tecnico,cajero',
            'activo' => 'sometimes|boolean'
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $usuario->update($validated);
        return $usuario;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usuario $usuario)
    {
        $usuario->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
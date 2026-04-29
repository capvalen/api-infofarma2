<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Producto::with(['variantes', 'propiedades', 'proveedores', 'laboratorios', 'categorias', 'principiosActivos'])
            ->orderBy('id', 'desc');

        if ($request->has('todos')) {
            return $query->get();
        } else {
            return $query->limit(50)->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'stock' => 'integer|min:0',
            'stock_minimo' => 'integer|min:0',
            'alerta_minimo' => 'boolean',
            'porcentaje' => 'numeric|min:0',
            'alerta_vencimiento' => 'integer|min:0',
            'supervisado' => 'boolean',
            'observaciones' => 'nullable|string',

            // Validación de variantes (anidadas)
            'variantes' => 'sometimes|array',
            'variantes.*.nombre' => 'required_with:variantes|string|max:100',
            'variantes.*.factor_conversion' => 'required_with:variantes|numeric|min:0',
            'variantes.*.unidad' => 'required_with:variantes|string|max:50',
            'variantes.*.precio' => 'required_with:variantes|numeric|min:0',
            'variantes.*.gravado' => 'boolean'
        ]);


        $producto = Producto::create($validated);
        $variantes = $validated['variantes'] ?? [];
        $cantidad = $producto->stock;

        // 2. Crear variantes asociadas (producto_id se asigna automáticamente)
        if (!empty($variantes)) {
            //primer stock agregado
            foreach ($variantes as $varianteData) {
                $variante = $producto->variantes()->create($varianteData);
                //$cantidad = $varianteData['cantidad'] ?? 0;

                if ($cantidad !== 0) {
                    $variante->stock()->create(['cantidad' => $cantidad]);
                }
            }
        }

        return $producto->refresh()
        ->load(['variantes', 'propiedades', 'proveedores', 'laboratorios', 'categorias', 'principiosActivos']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return $producto
        ->load(['variantes', 'propiedades', 'proveedores', 'laboratorios', 'categorias', 'principiosActivos']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'stock' => 'sometimes|integer|min:0',
            'stock_minimo' => 'sometimes|integer|min:0',
            'alerta_minimo' => 'sometimes|boolean',
            'porcentaje' => 'sometimes|numeric|min:0',
            'alerta_vencimiento' => 'sometimes|integer|min:0',
            'supervisado' => 'sometimes|boolean',
            'observaciones' => 'nullable|string'
        ]);

        $producto->update($validated);

        

        return $producto;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        $producto->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }

    public function attachCategoria(Producto $producto, Categoria $categoria)
    {
        // Verificar si ya existe la relación para evitar duplicados
        $yaAsignada = $producto->categorias()
            ->where('categoria_id', $categoria->id)
            ->exists();

        if ($yaAsignada) {
            return response()->json([
                'message' => 'Esta categoría ya está asignada al producto.',
                'producto_id' => $producto->id,
                'categoria_id' => $categoria->id
            ], 409); // 409 Conflict
        }

        // Insertar en la tabla pivot `producto_categoria`
        $producto->categorias()->attach($categoria->id);

        return response()->json([
            'message' => 'Categoría asignada correctamente.',
            'producto_id' => $producto->id,
            'categoria_id' => $categoria->id
        ], 200);
    }
    //detach
    public function detachCategoria(Producto $producto, Categoria $categoria)
    {
        // Verificar si la relación existe antes de intentar eliminarla
        if (!$producto->categorias()->where('categoria_id', $categoria->id)->exists()) {
            return response()->json([
                'message' => 'Esta categoría no está asignada a este producto.',
                'producto_id' => $producto->id,
                'categoria_id' => $categoria->id
            ], 409); // 409 Conflict es apropiado para indicar que la acción no se puede realizar porque la relación no existe
        }

        $producto->categorias()->detach($categoria->id);

        return response()->json([
            'message' => 'Categoría desvinculada correctamente.',
            'producto_id' => $producto->id,
            'categoria_id' => $categoria->id
        ], 200);
    }
}
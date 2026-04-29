<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use Illuminate\Http\Request;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Compra::with(['proveedor', 'usuario', 'detalles'])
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
            'tipo_comprobante' => 'required|in:boleta,factura,ticket',
            'serie' => 'required|string|max:20',
            'correlativo' => 'required|string|max:20',
            'proveedor_id' => 'required|exists:proveedores,id',
            'usuario_id' => 'required|exists:usuarios,id',
            'fecha' => 'required|date',
            'estado_pago' => 'sometimes|in:pendiente,pagado,cancelado,anulado',
            'descuento' => 'sometimes|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'sometimes|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'fecha_vencimiento_pago' => 'nullable|date',
            'observacion' => 'nullable|string',
            'activo' => 'boolean'
        ]);

        $compra = Compra::firstOrCreate(
            ['serie' => $validated['serie'], 'correlativo' => $validated['correlativo'], 'tipo_comprobante' => $validated['tipo_comprobante']],
            $validated
        );
        
        if ($request->has('detalles')) {
            foreach ($request->detalles as $detalle) {
                $compra->detalles()->create($detalle);
            }
        }

        return $compra->load(['proveedor', 'usuario', 'detalles'])->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(Compra $compra)
    {
        return $compra->load(['proveedor', 'usuario', 'detalles']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Compra $compra)
    {
        $validated = $request->validate([
            'tipo_comprobante' => 'sometimes|in:boleta,factura,ticket',
            'serie' => 'sometimes|string|max:20',
            'correlativo' => 'sometimes|string|max:20',
            'proveedor_id' => 'sometimes|exists:proveedores,id',
            'usuario_id' => 'sometimes|exists:usuarios,id',
            'fecha' => 'sometimes|date',
            'estado_pago' => 'sometimes|in:pendiente,pagado,cancelado,anulado',
            'descuento' => 'sometimes|numeric|min:0',
            'subtotal' => 'sometimes|numeric|min:0',
            'igv' => 'sometimes|numeric|min:0',
            'total' => 'sometimes|numeric|min:0',
            'fecha_vencimiento_pago' => 'nullable|date',
            'observacion' => 'nullable|string',
            'activo' => 'sometimes|boolean'
        ]);

        $compra->update($validated);
        return $compra->load(['proveedor', 'usuario', 'detalles']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Compra $compra)
    {
        $compra->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
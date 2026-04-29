<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Venta::with(['cliente', 'usuario', 'detalles'])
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
            'cliente_id' => 'nullable|exists:clientes,id',
            'usuario_id' => 'required|exists:usuarios,id',
            'fecha' => 'required|date',
            'estado_pago' => 'sometimes|in:pendiente,pagado,cancelado,anulado',
            'descuento' => 'sometimes|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'sometimes|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'observacion' => 'nullable|string',
            'activo' => 'boolean'
        ]);

        $venta = Venta::firstOrCreate(
            ['serie' => $validated['serie'], 'correlativo' => $validated['correlativo'], 'tipo_comprobante' => $validated['tipo_comprobante']],
            $validated
        );
        
        if ($request->has('detalles')) {
            foreach ($request->detalles as $detalle) {
                $venta->detalles()->create($detalle);
            }
        }

        return $venta->load(['cliente', 'usuario', 'detalles'])->refresh();
    }

    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        return $venta->load(['cliente', 'usuario', 'detalles']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta)
    {
        $validated = $request->validate([
            'tipo_comprobante' => 'sometimes|in:boleta,factura,ticket',
            'serie' => 'sometimes|string|max:20',
            'correlativo' => 'sometimes|string|max:20',
            'cliente_id' => 'nullable|exists:clientes,id',
            'usuario_id' => 'sometimes|exists:usuarios,id',
            'fecha' => 'sometimes|date',
            'estado_pago' => 'sometimes|in:pendiente,pagado,cancelado,anulado',
            'descuento' => 'sometimes|numeric|min:0',
            'subtotal' => 'sometimes|numeric|min:0',
            'igv' => 'sometimes|numeric|min:0',
            'total' => 'sometimes|numeric|min:0',
            'observacion' => 'nullable|string',
            'activo' => 'sometimes|boolean'
        ]);

        $venta->update($validated);
        return $venta->load(['cliente', 'usuario', 'detalles']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        $venta->update([
            'activo' => 0
        ]);
        return response('Contenido deshabilitado');
    }
}
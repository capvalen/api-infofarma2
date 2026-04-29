<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Pago::with(['pagable'])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'venta_id' => 'nullable|exists:ventas,id',
            'metodo' => 'required|in:efectivo,tarjeta,POS,yape,plin',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'referencia' => 'nullable|string',
            'pagable_id' => 'required',
            'pagable_type' => 'required|in:App\\Models\\Venta,App\\Models\\Compra'
        ]);

        return Pago::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Pago $pago)
    {
        return $pago->load('pagable');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pago $pago)
    {
        $validated = $request->validate([
            'metodo' => 'sometimes|in:efectivo,tarjeta,POS,yape,plin',
            'monto' => 'sometimes|numeric|min:0',
            'fecha_pago' => 'sometimes|date',
            'referencia' => 'nullable|string',
        ]);

        $pago->update($validated);
        return $pago->load('pagable');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pago $pago)
    {
        $pago->delete();
        return response()->noContent();
    }
}
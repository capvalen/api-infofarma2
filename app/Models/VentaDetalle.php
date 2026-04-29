<?php

namespace App\Models;

class VentaDetalle extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'producto_variante_id');
    }
}
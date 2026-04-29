<?php

namespace App\Models;

class CajaDetalle extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function caja()
    {
        return $this->belongsTo(Caja::class);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
}
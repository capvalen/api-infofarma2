<?php

namespace App\Models;

class ProductoVariante extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function stock()
    {
        return $this->hasOne(Stock::class, 'variante_id');
    }

    public function codigoBarra()
    {
        return $this->hasOne(CodigoBarra::class);
    }

    public function historialPrecios()
    {
        return $this->hasMany(HistorialPrecio::class);
    }

    public function ventaDetalle()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    public function compraDetalle()
    {
        return $this->hasMany(CompraDetalle::class);
    }
}
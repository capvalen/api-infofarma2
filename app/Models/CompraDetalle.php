<?php

namespace App\Models;

class CompraDetalle extends \Illuminate\Database\Eloquent\Model
{
	protected $table = "compras_detalle";
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'producto_variante_id');
    }
}
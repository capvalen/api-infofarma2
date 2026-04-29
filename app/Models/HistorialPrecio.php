<?php

namespace App\Models;

class HistorialPrecio extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'producto_variante_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}
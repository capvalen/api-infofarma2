<?php

namespace App\Models;

class ProductoPrincipioActivo extends \Illuminate\Database\Eloquent\Model
{
	protected $table = "producto_principio_activo";
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function principioActivo()
    {
        return $this->belongsTo(PrincipioActivo::class);
    }
}
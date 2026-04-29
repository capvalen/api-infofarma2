<?php

namespace App\Models;

class PrincipioActivo extends \Illuminate\Database\Eloquent\Model
{
	protected $table = "principios_activos";
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_principio_activo');
    }
}
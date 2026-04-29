<?php

namespace App\Models;

class Propiedad extends \Illuminate\Database\Eloquent\Model
{
	protected $table="propiedades";
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_propiedad');
    }
}
<?php

namespace App\Models;

class Proveedor extends \Illuminate\Database\Eloquent\Model
{
	protected $table="proveedores";
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_proveedor');
    }
}
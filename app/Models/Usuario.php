<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $hidden = ['password'];

    public function caja()
    {
        return $this->hasMany(Caja::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }

    public function historialPrecios()
    {
        return $this->hasMany(HistorialPrecio::class);
    }
}
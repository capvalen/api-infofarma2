<?php

namespace App\Models;

class Pago extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function venta()
    {
        return $this->morphedByMany(Venta::class, 'pagable');
    }

    public function compra()
    {
        return $this->morphedByMany(Compra::class, 'pagable');
    }
}
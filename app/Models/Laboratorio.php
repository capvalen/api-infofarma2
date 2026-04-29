<?php

namespace App\Models;

class Laboratorio extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_laboratorio');
    }
}
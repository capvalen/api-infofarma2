<?php

namespace App\Models;

class Caja extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function detalles()
    {
        return $this->hasMany(CajaDetalle::class);
    }
}
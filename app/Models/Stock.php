<?php

namespace App\Models;

class Stock extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'variante_id');
    }
}
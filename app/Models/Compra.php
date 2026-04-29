<?php

namespace App\Models;

class Compra extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at', 'user_id'];

    protected $casts = [
        'fecha' => 'datetime',
        'fecha_vencimiento_pago' => 'datetime',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }

    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class);
    }

    public function pagos()
    {
        return $this->morphMany(Pago::class, 'pagable');
    }
}
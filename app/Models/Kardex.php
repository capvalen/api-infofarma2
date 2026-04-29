<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    protected $table = "kardexs";
    
    protected $guarded = ['id', 'created_at', 'updated_at'];
    
    protected $casts = [
        'fecha_hora' => 'datetime',
        'costo_unitario' => 'decimal:2',
        'costo_total' => 'decimal:2',
    ];
    
    // Relación con producto variante
    public function variante()
    {
        return $this->belongsTo(ProductoVariante::class, 'producto_variante_id');
    }
    
    // Relación polimórfica
    public function origen()
    {
        return $this->morphTo();
    }
    
    // Scope para filtros comunes
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }
    
    public function scopeEntreFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_hora', [$fechaInicio, $fechaFin]);
    }
}
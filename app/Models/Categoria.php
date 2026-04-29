<?php

namespace App\Models;

class Categoria extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id'];
    protected $hidden = ['activo'];
    

    protected static function booted()
		{
			static::addGlobalScope('activo', function ($query) {
					$query->where('activo', 1);
			});
		}
        
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_categoria');
    }
}
<?php

namespace App\Models;

class Cliente extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];
		//protected $with = ['puntajes'];
		protected static function booted()
		{
			static::addGlobalScope('activo', function ($query) {
					$query->where('activo', 1);
			});
		}
    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
    public function puntajes()
    {
        return $this->hasMany(Puntaje::class);
    }
}
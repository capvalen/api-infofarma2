<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Moneda extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

		protected static function booted()
		{
			static::addGlobalScope('activo', function ($query) {
					$query->where('activo', 1);
			});
		}
    
    public function empresa()
    {
        return $this->hasOne(Empresa::class);
    }
}
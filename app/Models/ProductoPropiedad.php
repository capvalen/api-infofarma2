<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoPropiedad extends Model
{
	protected $table='producto_propiedad';
    protected $guarded = ['id', 'created_at', 'updated_at'];

		protected function producto(){
			return $this->belongsTo(Producto::class);
		}
		protected function propiedad(){
			return $this->belongsTo(Propiedad::class);
		}
}

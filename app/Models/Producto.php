<?php

namespace App\Models;

class Producto extends \Illuminate\Database\Eloquent\Model
{
    protected $guarded = ['id', 'activo', 'created_at', 'updated_at'];

    public function variantes()
    {
        return $this->hasMany(ProductoVariante::class);
    }

    public function propiedades()
    {
        return $this->belongsToMany(Propiedad::class, 'producto_propiedad');
    }

    public function proveedores()
    {
        return $this->belongsToMany(Proveedor::class, 'producto_proveedor');
    }

    public function laboratorios()
    {
        return $this->belongsToMany(Laboratorio::class, 'producto_laboratorio');
    }

    public function categorias()
    {
        return $this->belongsToMany(Categoria::class, 'producto_categoria');
    }

    public function principiosActivos()
    {
        return $this->belongsToMany(PrincipioActivo::class, 'producto_principio_activo');
    }

    public function kardex()
    {
        return $this->hasMany(Kardex::class, 'producto_variante_id');
    }
    
}
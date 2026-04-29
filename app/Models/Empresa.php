<?php

namespace App\Models;

class Empresa extends \Illuminate\Database\Eloquent\Model
{
    protected $table = 'empresa';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
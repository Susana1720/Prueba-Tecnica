<?php

namespace App\Models;

use App\Models\Articulo;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'articulos_estados';
    
    public function articulos()
    {
        return $this->hasMany(Articulo::class);
    }

}

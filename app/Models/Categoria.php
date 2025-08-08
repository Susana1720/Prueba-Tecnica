<?php

namespace App\Models;

use App\Models\Articulo;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'articulos_categorias';
    protected $fillable = ['categoria'];


    public function articulos()
    {
        return $this->hasMany(Articulo::class);
    }

}

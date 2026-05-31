<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // Campos autorizados por la guía oficial para asignación masiva
    protected $fillable = ['nombre', 'marca', 'precio', 'stock', 'categoria_id', 'foto'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
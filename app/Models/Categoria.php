<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // Permitir asignación masiva para el Seeder
    protected $fillable = ['nombre'];

    // Relación de uno a muchos (Una categoría tiene muchos productos)
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
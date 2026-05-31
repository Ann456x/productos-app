<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria; // 🟢 Esta es la línea clave que faltaba

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = ['Tecnología', 'Ropa y Calzado', 'Hogar y Cocina', 'Libros', 'Deportes'];
        
        foreach ($categorias as $cat) {
            Categoria::create(['nombre' => $cat]);
        }
    }
}
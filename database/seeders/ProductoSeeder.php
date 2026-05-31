<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        // Creamos el usuario administrador oficial
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@productosapp.com',
            'password' => Hash::make('admin123'),
            'rol' => 'admin'
        ]);

        // Los 9 productos oficiales con marca y foto según el documento de la guía
        $productos = [
            ['nombre'=>'Laptop HP 15',        'marca'=>'HP',      'precio'=>2500.00,'stock'=>10,'categoria_id'=>1,'foto'=>'laptop-hp.jpg'],
            ['nombre'=>'Audifonos Bluetooth', 'marca'=>'Sony',    'precio'=> 120.50,'stock'=>25,'categoria_id'=>1,'foto'=>'audifonos-sony.jpg'],
            ['nombre'=>'Teclado Mecanico',    'marca'=>'Logitech','precio'=> 189.90,'stock'=>15,'categoria_id'=>1,'foto'=>'teclado-logitech.jpg'],
            ['nombre'=>'Polo Deportivo',      'marca'=>'Adidas',  'precio'=>  45.00,'stock'=>50,'categoria_id'=>2,'foto'=>'polo-adidas.jpg'],
            ['nombre'=>'Gorra Casual',        'marca'=>'Nike',    'precio'=>  35.00,'stock'=>30,'categoria_id'=>2,'foto'=>'gorra-nike.jpg'],
            ['nombre'=>'Cafe Organico 250g',  'marca'=>'Altomayo','precio'=>  18.90,'stock'=>100,'categoria_id'=>3,'foto'=>'cafe-altomayo.jpg'],
            ['nombre'=>'Avena Tres Ositos',   'marca'=>'3 Ositos','precio'=>   8.50,'stock'=>80,'categoria_id'=>3,'foto'=>'avena-3ositos.jpg'],
            ['nombre'=>'Lampara LED',         'marca'=>'Philips', 'precio'=>  55.00,'stock'=>20,'categoria_id'=>4,'foto'=>'lampara-philips.jpg'],
            ['nombre'=>'Pelota de Futbol',    'marca'=>'Mikasa',  'precio'=>  79.00,'stock'=>40,'categoria_id'=>5,'foto'=>'pelota-mikasa.jpg'],
        ];

        foreach ($productos as $p) {
            Producto::create($p);
        }
    }
}
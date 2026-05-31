<?php
 
namespace App\Http\Controllers;
 
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
 
class ProductoController extends Controller
{
    // Muestra la lista de todos los productos (como tabla básica)
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        return view('productos.index', compact('productos'));
    }
 
    // Muestra la galería de productos con fotos (Paso 5)
    public function galeria()
    {
        $productos = Producto::with('categoria')->get();
        return view('productos.galeria', compact('productos'));
    }
 
    // Muestra el detalle de un producto específico (Paso 5)
    public function show($id)
    {
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('productos.show', compact('producto'));
    }
}
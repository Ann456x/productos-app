<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CategoriaController;

// Si entran a la raíz, redirigir al login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grupo de rutas protegidas por inicio de sesión (Middleware auth)
Route::middleware(['auth'])->group(function () {
    
    // Panel de Inicio (Home)
    Route::get('/home', function () {
        $totalCategorias = \App\Models\Categoria::count();
        $totalProductos = \App\Models\Producto::count();
        return view('home', compact('totalCategorias', 'totalProductos'));
    })->name('home');

    // 🖼️ Rutas de la Galería de Fotos (Paso 5)
    Route::get('/galeria', [ProductoController::class, 'galeria'])->name('productos.galeria');
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');

    // 🛒 Rutas de Control de Sesión del Carrito de Compras (Paso 6)
    Route::get('/carrito',               [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::post('/carrito/quitar/{id}',  [CarritoController::class, 'quitar'])->name('carrito.quitar');
    Route::post('/carrito/vaciar',       [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

    // 🏆 NUEVA RUTA DEL RETO FINAL: Confirmación de pedido procesado
    Route::get('/carrito/confirmacion',  [CarritoController::class, 'confirmar'])->name('carrito.confirmacion');

    // Mantenimientos vacíos simulados para evitar errores de navegación del menú superior
    Route::get('/categorias', function() { return "Mantenimiento de Categorías (Próximo Lab)"; })->name('categorias.index');
});
@extends('layouts.app')
@section('titulo', 'Pedido Confirmado')

@section('contenido')
<div class="card" style="text-align: center; max-width: 600px; margin: 3rem auto; padding: 3rem;">
    <div style="font-size: 4rem; color: #27AE60; margin-bottom: 1rem;">✔</div>
    <h1 style="color: var(--primary-dk); margin-bottom: 1rem;">¡Pedido Procesado con Éxito!</h1>
    <p style="color: var(--text-light); margin-bottom: 2rem; font-size: 1.05rem;">
        Muchas gracias por su compra. Su solicitud está siendo empaquetada.
    </p>

    <div style="background: var(--bg); border-radius: var(--radius); padding: 1.5rem; text-align: left; margin-bottom: 2rem; border-left: 5px solid var(--primary);">
        <h3 style="margin-bottom: 0.8rem; font-size: 1.1rem; color: var(--text);">Resumen del Comprobante</h3>
        <p style="margin-bottom: 0.4rem;"><strong>Cliente comprador:</strong> {{ Auth::user()->name }}</p>
        <p style="margin-bottom: 0.4rem;"><strong>Correo registrado:</strong> {{ Auth::user()->email }}</p>
        <p style="margin-bottom: 0.4rem;"><strong>Fecha de operación:</strong> {{ now()->format('d/m/Y h:i A') }}</p>
        <p style="margin-bottom: 0;"><strong>Código de tracking:</strong> TRK-{{ rand(100000, 999999) }}</p>
    </div>

    <a href="{{ route('productos.galeria') }}" class="btn btn-primary" style="text-decoration: none;">
        Volver a la Galería de Tienda
    </a>
</div>
@endsection
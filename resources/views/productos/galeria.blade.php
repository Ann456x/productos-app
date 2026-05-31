@extends('layouts.app')
@section('titulo', 'Galeria de Productos')

@section('contenido')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1 style="color: var(--primary-dk); margin: 0;">Galería de Productos</h1>
    <span style="color: var(--text-light);">({{ $productos->count() }} productos)</span>
</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom: 1.5rem;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
        {{ session('error') }}
    </div>
@endif

@if($productos->isEmpty())
    <div class="alert alert-info">
        No hay productos registrados aún.
    </div>
@else
    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
        @foreach($productos as $producto)
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                
                {{-- Contenedor de Imagen --}}
                <div style="background: #f5f5f5; height: 180px; display: flex; align-items: center; justify-content: center; border-radius: calc(var(--radius) - 4px); margin-bottom: 1rem; overflow: hidden;">
                    @if($producto->foto && file_exists(public_path('img/productos/' . $producto->foto)))
                        <img src="{{ asset('img/productos/' . $producto->foto) }}" alt="{{ $producto->nombre }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span style="color: var(--text-light); font-size: 0.9rem;">Sin imagen</span>
                    @endif
                </div>

                {{-- Cuerpo de la tarjeta --}}
                <div style="flex-grow: 1; margin-bottom: 1rem;">
                    <h3 style="margin: 0 0 0.3rem 0; font-size: 1.15rem; color: var(--text);">{{ $producto->nombre }}</h3>
                    <p style="margin: 0 0 0.8rem 0; color: var(--text-light); font-size: 0.85rem;">{{ $producto->marca }}</p>
                    
                    {{-- Control de Stock Condicional --}}
                    <div style="margin-bottom: 0.8rem;">
                        @if($producto->stock == 0)
                            <span style="background: #FADBD8; color: #C0392B; border-radius: 4px; font-size: 0.75rem; font-weight: bold; padding: 3px 8px;">AGOTADO</span>
                        @elseif($producto->stock <= 15)
                            <span style="background: #FCF3CF; color: #B7950B; border-radius: 4px; font-size: 0.75rem; font-weight: bold; padding: 3px 8px;">Stock bajo: {{ $producto->stock }}</span>
                        @else
                            <span style="background: #D4EFDF; color: #196F3D; border-radius: 4px; font-size: 0.75rem; font-weight: bold; padding: 3px 8px;">Stock: {{ $producto->stock }}</span>
                        @endif
                    </div>

                    <p style="margin: 0; color: var(--primary); font-size: 1.3rem; font-weight: bold;">S/. {{ number_format($producto->precio, 2) }}</p>
                </div>

                {{-- Pie de la tarjeta --}}
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.8rem; border-top: 1px solid #eee;">
                    <span style="font-size: 0.8rem; background: #eee; padding: 2px 6px; border-radius: 4px; color: var(--text-light);">
                        {{ $producto->categoria->descripcion ?? 'Sin cat.' }}
                    </span>
                    
                    <div style="display: flex; gap: 0.4rem;">
                        <a href="{{ route('productos.show', $producto->id) }}" class="btn btn-outline btn-sm" style="padding: 4px 8px;">Ver</a>
                        
                        {{-- Botón deshabilitado si el stock es cero --}}
                        @if($producto->stock > 0)
                            <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" style="padding: 4px 8px;">+ Carrito</button>
                            </form>
                        @else
                            <button class="btn btn-sm" disabled style="background: #7F8C8D; color: #fff; cursor: not-allowed; opacity: 0.6; padding: 4px 8px;">Agotado</button>
                        @endif
                    </div>
                </div>

            </div>
        @endforeach
    </div>
@endif
@endsection
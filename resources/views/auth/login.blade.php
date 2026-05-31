{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Iniciar Sesion')

@section('contenido')
<div style="display: flex; justify-content: center; align-items: center; margin-top: 3rem;">
    <div class="card" style="width: 100%; max-width: 400px; padding: 2rem;">
        <h2 style="color: var(--primary-dk); text-align: center; margin-bottom: 0.5rem;">Iniciar Sesión</h2>
        <p style="color: var(--text-light); text-align: center; margin-bottom: 2rem; font-size: 0.9rem;">
            Ingrese sus credenciales para acceder al sistema
        </p>

        {{-- Errores de validación --}}
        @if($errors->any())
            <div class="alert alert-danger" style="padding: 0.7rem 1rem; font-size: 0.85rem; margin-bottom: 1.5rem;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" name="email" id="email" value="admin@productosapp.com" required placeholder="ejemplo@correo.com">
            </div>

            <div class="form-group" style="margin-bottom: 1.8rem;">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" value="admin123" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                Ingresar al Sistema
            </button>
        </form>
    </div>
</div>
@endsection
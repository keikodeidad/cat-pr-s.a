@extends('layouts.auth')

@section('title', 'Cambiar contraseña')
@section('subtitle', 'Actualice su contraseña de administrador')

@section('content')
    <h2 class="text-lg font-bold text-gray-800 mb-6 text-center">Cambiar contraseña</h2>

    <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña actual</label>
            <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            @error('current_password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Nueva contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            <p class="text-xs text-gray-500 mt-1">Mínimo 8 caracteres.</p>
            @error('password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmar nueva contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
        </div>

        <div class="flex items-center justify-between pt-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow transition">
                Actualizar contraseña
            </button>
            <a href="{{ route('asistencias.index') }}" class="text-sm text-gray-600 hover:underline">Volver</a>
        </div>
    </form>
@endsection

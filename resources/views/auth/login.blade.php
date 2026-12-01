@extends('layouts.auth')

@section('title', 'Iniciar sesión')

@section('subtitle', 'Ingrese con su cuenta de administrador')

@section('content')
    <h2 class="text-lg font-bold text-gray-800 mb-6 text-center">Iniciar sesión</h2>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   autocomplete="username" autofocus required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            @error('email')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
            <input id="password" type="password" name="password"
                   autocomplete="current-password" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            @error('password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            Recordar mi sesión
        </label>

        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg shadow transition text-sm">
            Ingresar al sistema
        </button>
    </form>

    @env('local')
        <p class="mt-5 text-center text-xs text-gray-500">
            Credencial inicial de demostración:
            <code class="bg-gray-100 px-1 rounded">{{ config('admin.email') }}</code>
            / <code class="bg-gray-100 px-1 rounded">{{ config('admin.password') }}</code>
        </p>
    @endenv
@endsection

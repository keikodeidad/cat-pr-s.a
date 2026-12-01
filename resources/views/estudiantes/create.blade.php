@extends('layouts.app')

@section('title', 'Registrar Estudiante')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded-xl shadow-lg border border-gray-200 p-6 sm:p-8">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6">Registrar Nuevo Estudiante</h1>

        <form action="{{ route('estudiantes.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre completo</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <p class="text-xs text-gray-500 bg-gray-50 rounded-lg p-3">
                Se generará una contraseña temporal aleatoria. El estudiante no podrá ingresar al panel administrativo.
            </p>

            <div class="flex items-center justify-between pt-2">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow transition">
                    Guardar Estudiante
                </button>
                <a href="{{ route('estudiantes.index') }}" class="text-gray-600 hover:underline text-sm">Volver</a>
            </div>
        </form>
    </div>
@endsection

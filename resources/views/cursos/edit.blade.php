@extends('layouts.app')

@section('title', 'Editar Curso')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded-xl shadow-lg border border-gray-200 p-6 sm:p-8">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6">Editar Curso</h1>

        <form action="{{ route('cursos.update', $course) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="codigo" class="block text-sm font-medium text-gray-700 mb-1">Código del curso</label>
                <input id="codigo" type="text" name="codigo" value="{{ old('codigo', $course->codigo) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('codigo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre del curso</label>
                <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $course->nombre) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('nombre') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="ciclo" class="block text-sm font-medium text-gray-700 mb-1">Ciclo</label>
                <input id="ciclo" type="text" name="ciclo" value="{{ old('ciclo', $course->ciclo) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('ciclo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between pt-2">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow transition">
                    Actualizar Curso
                </button>
                <a href="{{ route('cursos.index') }}" class="text-gray-600 hover:underline text-sm">Volver</a>
            </div>
        </form>
    </div>
@endsection

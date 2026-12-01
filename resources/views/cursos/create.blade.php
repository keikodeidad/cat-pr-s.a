@extends('layouts.app')

@section('title', 'Registrar Curso')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded-xl shadow-lg border border-gray-200 p-6 sm:p-8">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6">Registrar Nuevo Curso</h1>

        <form action="{{ route('cursos.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="codigo" class="block text-sm font-medium text-gray-700 mb-1">Código del curso</label>
                <input id="codigo" type="text" name="codigo" value="{{ old('codigo') }}" required placeholder="Ej: TI-401"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('codigo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">Nombre de la unidad didáctica</label>
                <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" required placeholder="Ej: Arquitectura de Plataformas"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('nombre') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="ciclo" class="block text-sm font-medium text-gray-700 mb-1">Ciclo de estudios</label>
                <select id="ciclo" name="ciclo" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                    <option value="">Seleccione el ciclo...</option>
                    @foreach (['I Semestre', 'II Semestre', 'III Semestre', 'IV Semestre', 'V Semestre', 'VI Semestre'] as $ciclo)
                        <option value="{{ $ciclo }}" @selected(old('ciclo') == $ciclo)>{{ $ciclo }}</option>
                    @endforeach
                </select>
                @error('ciclo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between pt-2">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow transition">
                    Guardar Curso
                </button>
                <a href="{{ route('cursos.index') }}" class="text-gray-600 hover:underline text-sm">Cancelar</a>
            </div>
        </form>
    </div>
@endsection

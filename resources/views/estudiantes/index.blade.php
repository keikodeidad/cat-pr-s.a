@extends('layouts.app')

@section('title', 'Gestión de Estudiantes')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-gray-100">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Gestión de Estudiantes</h1>
                <p class="text-sm text-gray-500">Listado y administración de alumnos matriculados.</p>
            </div>
            <a href="{{ route('estudiantes.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold py-2 px-4 rounded-lg shadow transition inline-flex items-center gap-2">
                + Nuevo Estudiante
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 text-left text-xs sm:text-sm uppercase font-semibold">
                        <th class="py-3 px-4 border-b">ID</th>
                        <th class="py-3 px-4 border-b">Nombre del Estudiante</th>
                        <th class="py-3 px-4 border-b">Correo Electrónico</th>
                        <th class="py-3 px-4 border-b text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-xs sm:text-sm">
                    @forelse ($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 border-b">{{ $student->id }}</td>
                            <td class="py-3 px-4 border-b font-medium text-gray-800">{{ $student->name }}</td>
                            <td class="py-3 px-4 border-b">{{ $student->email }}</td>
                            <td class="py-3 px-4 border-b text-center whitespace-nowrap space-x-1">
                                <a href="{{ route('estudiantes.edit', $student) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-2.5 py-1 rounded text-xs font-semibold">Editar</a>
                                <form action="{{ route('estudiantes.destroy', $student) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('¿Está seguro de eliminar este estudiante?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2.5 py-1 rounded text-xs font-semibold">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-500">No hay estudiantes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

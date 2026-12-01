@extends('layouts.app')

@section('title', 'Gestión de Cursos')

@section('content')
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-gray-100">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Gestión de Cursos</h1>
                <p class="text-sm text-gray-500">Listado de unidades didácticas.</p>
            </div>
            <a href="{{ route('cursos.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2 px-4 rounded-lg shadow transition inline-flex items-center gap-2">
                + Nuevo Curso
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 text-left text-xs sm:text-sm uppercase font-semibold">
                        <th class="py-3 px-4 border-b">Código</th>
                        <th class="py-3 px-4 border-b">Nombre del Curso</th>
                        <th class="py-3 px-4 border-b">Ciclo</th>
                        <th class="py-3 px-4 border-b text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-xs sm:text-sm">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 border-b font-medium text-gray-800">{{ $course->codigo }}</td>
                            <td class="py-3 px-4 border-b">{{ $course->nombre }}</td>
                            <td class="py-3 px-4 border-b">
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap">
                                    {{ $course->ciclo }}
                                </span>
                            </td>
                            <td class="py-3 px-4 border-b text-center whitespace-nowrap space-x-1">
                                <a href="{{ route('cursos.edit', $course) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-2.5 py-1 rounded text-xs font-semibold">Editar</a>
                                <form action="{{ route('cursos.destroy', $course) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('¿Está seguro de eliminar este curso?');">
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
                            <td colspan="4" class="py-6 text-center text-gray-500">No hay cursos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $courses->links() }}
        </div>
    </div>
@endsection

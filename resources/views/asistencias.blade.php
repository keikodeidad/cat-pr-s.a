@extends('layouts.app')

@section('title', 'Control de Asistencia')

@section('content')
    @php
        $estados = [
            'Presente' => 'bg-green-100 text-green-800',
            'Tardanza' => 'bg-amber-100 text-amber-800',
            'Falta' => 'bg-red-100 text-red-800',
            'Justificado' => 'bg-blue-100 text-blue-800',
        ];
    @endphp

    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-gray-100">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Control de Asistencia</h1>
                <p class="text-sm text-gray-500">Registro, consultas y seguimiento académico.</p>
            </div>
            <a href="{{ route('asistencias.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2 px-4 rounded-lg shadow transition inline-flex items-center gap-2">
                + Registrar Asistencia
            </a>
        </div>

        <form method="GET" action="{{ route('asistencias.index') }}"
              class="mb-6 bg-gray-50 p-4 rounded-xl border border-gray-200 flex flex-wrap gap-4 items-end">
            <div>
                <label for="fecha" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Fecha</label>
                <input id="fecha" type="date" name="fecha" value="{{ request('fecha') }}"
                       class="border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 border bg-white">
            </div>

            <div>
                <label for="course_id" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Curso</label>
                <select id="course_id" name="course_id"
                        class="border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 border bg-white">
                    <option value="">Todos los cursos</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                            {{ $course->codigo }} - {{ $course->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="search" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Estudiante</label>
                <input id="search" type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nombre del estudiante..."
                       class="border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 border bg-white">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition text-sm font-semibold shadow">
                    🔍 Filtrar / Consultar
                </button>
                <a href="{{ route('asistencias.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition text-sm font-semibold flex items-center">
                    Limpiar
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 text-left text-xs sm:text-sm uppercase font-semibold">
                        <th class="py-3 px-4 border-b">ID</th>
                        <th class="py-3 px-4 border-b">Estudiante</th>
                        <th class="py-3 px-4 border-b">Curso</th>
                        <th class="py-3 px-4 border-b">Fecha</th>
                        <th class="py-3 px-4 border-b">Estado</th>
                        <th class="py-3 px-4 border-b text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-xs sm:text-sm">
                    @forelse ($attendances as $attendance)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 border-b">{{ $attendance->id }}</td>
                            <td class="py-3 px-4 border-b font-medium text-gray-800">{{ $attendance->user->name ?? 'N/D' }}</td>
                            <td class="py-3 px-4 border-b">{{ $attendance->course->nombre ?? 'N/D' }}</td>
                            <td class="py-3 px-4 border-b">{{ $attendance->date }}</td>
                            <td class="py-3 px-4 border-b">
                                <span class="{{ $estados[$attendance->status] ?? 'bg-gray-100 text-gray-800' }} text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap">
                                    {{ $attendance->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 border-b text-center whitespace-nowrap space-x-1">
                                <a href="{{ route('asistencias.edit', $attendance) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-2.5 py-1 rounded text-xs font-semibold">Editar</a>
                                <form action="{{ route('asistencias.destroy', $attendance) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('¿Está seguro de eliminar este registro?');">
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
                            <td colspan="6" class="py-6 text-center text-gray-500">
                                No hay asistencias registradas con los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $attendances->links() }}
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Editar Asistencia')

@section('content')
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-lg border border-gray-200 p-6 sm:p-8">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 mb-6">Editar Registro de Asistencia</h1>

        <form action="{{ route('asistencias.update', $attendance) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Estudiante</label>
                <select id="user_id" name="user_id" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                    <option value="">Seleccione un estudiante...</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id', $attendance->user_id) == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="course_id" class="block text-sm font-medium text-gray-700 mb-1">Curso</label>
                <select id="course_id" name="course_id" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                    <option value="">Seleccione un curso...</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id', $attendance->course_id) == $course->id)>
                            {{ $course->codigo }} - {{ $course->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('course_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
                <input id="date" type="date" name="date" value="{{ old('date', $attendance->date) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                @error('date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <select id="status" name="status" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:border-indigo-500 text-sm">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $attendance->status) == $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between pt-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm shadow transition">
                    Actualizar Asistencia
                </button>
                <a href="{{ route('asistencias.index') }}" class="text-gray-600 hover:underline text-sm">Volver</a>
            </div>
        </form>
    </div>
@endsection

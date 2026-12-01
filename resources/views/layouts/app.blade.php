<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Control de Asistencia') - IESTP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal antialiased">
    <nav class="bg-white p-3 mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 shadow-sm">
        <div class="flex items-center space-x-2">
            <span class="bg-indigo-600 text-white font-bold px-2.5 py-1 rounded-lg text-xs sm:text-sm">IESTP</span>
            <span class="font-semibold text-gray-700 text-sm sm:text-base">Sistema de Asistencia</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('asistencias.index') }}" @class([
                'text-sm font-semibold py-2 px-3 rounded-lg transition',
                'bg-indigo-600 text-white shadow-sm' => request()->routeIs('asistencias.*'),
                'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-gray-900' => ! request()->routeIs('asistencias.*'),
            ])>📋 Asistencias</a>
            <a href="{{ route('estudiantes.index') }}" @class([
                'text-sm font-semibold py-2 px-3 rounded-lg transition',
                'bg-green-600 text-white shadow-sm' => request()->routeIs('estudiantes.*'),
                'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-gray-900' => ! request()->routeIs('estudiantes.*'),
            ])>👥 Estudiantes</a>
            <a href="{{ route('cursos.index') }}" @class([
                'text-sm font-semibold py-2 px-3 rounded-lg transition',
                'bg-indigo-600 text-white shadow-sm' => request()->routeIs('cursos.*'),
                'bg-gray-100 text-gray-600 hover:bg-gray-200 hover:text-gray-900' => ! request()->routeIs('cursos.*'),
            ])>📚 Cursos</a>

            <span class="hidden sm:inline text-xs text-gray-500 border-l pl-3 ml-1">
                {{ Auth::user()->name }}
            </span>
            <a href="{{ route('profile.password') }}" class="text-xs text-gray-500 hover:text-indigo-600 underline">Cambiar clave</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold py-2 px-3 rounded-lg transition">
                    Salir
                </button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto max-w-6xl px-4 pb-10">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold mb-1">Por favor corrija los siguientes errores:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>

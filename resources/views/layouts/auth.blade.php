<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Acceso') - IESTP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased flex items-center justify-center min-h-screen px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <span class="bg-indigo-600 text-white font-bold px-3 py-1.5 rounded-lg text-sm">IESTP</span>
            <h1 class="mt-3 text-xl font-bold text-gray-800">Sistema de Control de Asistencia</h1>
            <p class="text-sm text-gray-500">@yield('subtitle', 'Acceso para administradores')</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 sm:p-8">
            @yield('content')
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">© {{ date('Y') }} IESTP — Uso interno</p>
    </div>
</body>
</html>

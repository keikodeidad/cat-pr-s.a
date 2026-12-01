<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Acceso público: sólo la pantalla de ingreso
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');

/*
|--------------------------------------------------------------------------
| Área protegida: requiere sesión de administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/perfil/cambiar-clave', [AuthController::class, 'showChangePasswordForm'])
        ->name('profile.password');
    Route::put('/perfil/cambiar-clave', [AuthController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::redirect('/', '/asistencias');

    // Módulo de asistencias (CRUD sin show)
    Route::resource('asistencias', AttendanceController::class)
        ->except(['show'])
        ->parameters(['asistencias' => 'attendance']);

    // Módulo de estudiantes (CRUD sin show)
    Route::resource('estudiantes', StudentController::class)
        ->except(['show'])
        ->parameters(['estudiantes' => 'student']);

    // Módulo de cursos (CRUD sin show)
    Route::resource('cursos', CourseController::class)
        ->except(['show'])
        ->parameters(['cursos' => 'course']);
});

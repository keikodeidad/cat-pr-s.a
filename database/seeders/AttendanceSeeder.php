<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AttendanceSeeder extends Seeder
{
    /**
     * Datos de demostración alineados con el esquema real (cursos: codigo/nombre/ciclo).
     */
    public function run(): void
    {
        $student = User::firstOrCreate(
            ['email' => 'estudiante@tec.edu.pe'],
            [
                'name' => 'Juan Pérez Quispe',
                'password' => Hash::make('Estudiante123!'),
                'is_admin' => false,
            ]
        );

        $course = Course::firstOrCreate(
            ['codigo' => 'APW-101'],
            [
                'nombre' => 'Arquitectura y Programación Web',
                'ciclo' => 'IV Semestre',
            ]
        );

        Attendance::firstOrCreate(
            [
                'user_id' => $student->id,
                'course_id' => $course->id,
                'date' => now()->toDateString(),
            ],
            ['status' => 'Presente']
        );
    }
}

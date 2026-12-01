<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relación con el estudiante/usuario
            $table->foreignId('course_id')->constrained('cursos')->onDelete('cascade'); // Relación con el curso (tabla única 'cursos')
            $table->date('date'); // Fecha de asistencia
            $table->enum('status', ['Presente', 'Tardanza', 'Falta', 'Justificado'])->default('Presente'); // Regla de negocio exigida
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};

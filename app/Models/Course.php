<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    // Aquí le decimos que use la tabla 'cursos' de tu base de datos
    protected $table = 'cursos';

    protected $fillable = [
        'codigo',
        'nombre',
        'ciclo',
    ];

    /**
     * Asistencias registradas para este curso.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}

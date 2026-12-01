<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'course_id', 'date', 'status'];

    /**
     * Estudiante al que pertenece la asistencia.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Curso al que pertenece la asistencia (tabla única "cursos").
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}

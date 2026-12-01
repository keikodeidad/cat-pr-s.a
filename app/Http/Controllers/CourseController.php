<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    private array $messages = [
        'codigo.required' => 'El código del curso es obligatorio.',
        'codigo.unique' => 'Ya existe un curso con ese código.',
        'nombre.required' => 'El nombre del curso es obligatorio.',
        'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
        'ciclo.required' => 'El ciclo es obligatorio.',
        'ciclo.max' => 'El ciclo no puede superar los 50 caracteres.',
    ];

    /**
     * Reglas de validación. En update se ignora el curso actual.
     */
    private function rules(?Course $course = null): array
    {
        $uniqueCode = $course
            ? 'unique:cursos,codigo,'.$course->id
            : 'unique:cursos,codigo';

        return [
            'codigo' => ['required', 'string', 'max:255', $uniqueCode],
            'nombre' => ['required', 'string', 'max:255'],
            'ciclo' => ['required', 'string', 'max:50'],
        ];
    }

    /**
     * Listado paginado de cursos.
     */
    public function index(): View
    {
        $courses = Course::latest()->paginate(10);

        return view('cursos.index', compact('courses'));
    }

    /**
     * Formulario de registro.
     */
    public function create(): View
    {
        return view('cursos.create');
    }

    /**
     * Guarda un curso.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages);

        Course::create($validated);

        return redirect()->route('cursos.index')
            ->with('success', 'Curso registrado correctamente.');
    }

    /**
     * Formulario de edición (route model binding).
     */
    public function edit(Course $course): View
    {
        return view('cursos.edit', compact('course'));
    }

    /**
     * Actualiza un curso.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate($this->rules($course), $this->messages);

        $course->update($validated);

        return redirect()->route('cursos.index')
            ->with('success', 'Curso actualizado exitosamente.');
    }

    /**
     * Elimina un curso.
     */
    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('cursos.index')
            ->with('success', 'Curso eliminado correctamente.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    private array $messages = [
        'name.required' => 'El nombre del estudiante es obligatorio.',
        'name.max' => 'El nombre no puede superar los 255 caracteres.',
        'email.required' => 'El correo electrónico es obligatorio.',
        'email.email' => 'El correo electrónico no tiene un formato válido.',
        'email.unique' => 'Ya existe un estudiante con ese correo electrónico.',
    ];

    /**
     * Devuelve únicamente usuarios con rol de estudiante.
     */
    private function student(string $id): User
    {
        return User::where('is_admin', false)->findOrFail($id);
    }

    /**
     * Listado de estudiantes (usuarios no administradores).
     */
    public function index(): View
    {
        $students = User::where('is_admin', false)->orderBy('name')->get();

        return view('estudiantes.index', compact('students'));
    }

    /**
     * Formulario de registro.
     */
    public function create(): View
    {
        return view('estudiantes.create');
    }

    /**
     * Guarda un estudiante con contraseña temporal aleatoria.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
        ], $this->messages);

        $temporaryPassword = Str::password(16);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $temporaryPassword,
            'is_admin' => false,
        ]);

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante registrado. Contraseña temporal: '.$temporaryPassword);
    }

    /**
     * Formulario de edición.
     */
    public function edit(string $id): View
    {
        return view('estudiantes.edit', [
            'student' => $this->student($id),
        ]);
    }

    /**
     * Actualiza un estudiante.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $student = $this->student($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($student->id)],
        ], $this->messages);

        $student->update($validated);

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    /**
     * Elimina un estudiante (y sus asistencias en cascada).
     */
    public function destroy(string $id): RedirectResponse
    {
        $this->student($id)->delete();

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante eliminado correctamente.');
    }
}

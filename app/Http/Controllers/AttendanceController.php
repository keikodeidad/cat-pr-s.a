<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /** Estados de negocio permitidos para una asistencia. */
    public const STATUSES = ['Presente', 'Tardanza', 'Falta', 'Justificado'];

    /** Reglas de validación compartidas entre store y update. */
    private function rules(Request $request, ?Attendance $attendance = null): array
    {
        $uniquePerDay = Rule::unique('attendances', 'date')
            ->where(function ($query) use ($request) {
                $query->where('user_id', $request->input('user_id'))
                    ->where('course_id', $request->input('course_id'));
            });

        if ($attendance !== null) {
            $uniquePerDay->ignore($attendance->id);
        }

        return [
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('is_admin', false),
            ],
            'course_id' => ['required', 'exists:cursos,id'],
            'date' => ['required', 'date', $uniquePerDay],
            'status' => ['required', Rule::in(self::STATUSES)],
        ];
    }

    private array $messages = [
        'user_id.required' => 'Debe seleccionar un estudiante.',
        'user_id.exists' => 'El estudiante seleccionado no existe.',
        'course_id.required' => 'Debe seleccionar un curso.',
        'course_id.exists' => 'El curso seleccionado no existe.',
        'date.required' => 'La fecha es obligatoria.',
        'date.date' => 'La fecha no es válida.',
        'date.unique' => 'Ya existe una asistencia para este estudiante, curso y fecha.',
        'status.required' => 'Debe seleccionar un estado.',
        'status.in' => 'El estado seleccionado no es válido.',
    ];

    /**
     * Listado con filtros combinables por curso, fecha y estudiante.
     */
    public function index(Request $request): View
    {
        $query = Attendance::with(['user', 'course']);

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('fecha')) {
            $query->whereDate('date', $request->fecha);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($query) use ($search) {
                $query->where('is_admin', false)
                    ->where('name', 'like', "%{$search}%");
            });
        }

        $attendances = $query->latest()->paginate(15)->withQueryString();
        $courses = Course::orderBy('nombre')->get();

        return view('asistencias', compact('attendances', 'courses'));
    }

    /**
     * Formulario de registro.
     */
    public function create(): View
    {
        return view('crear_asistencia', [
            'users' => User::where('is_admin', false)->orderBy('name')->get(),
            'courses' => Course::orderBy('nombre')->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    /**
     * Guarda una nueva asistencia.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules($request), $this->messages);

        Attendance::create($validated);

        return redirect()->route('asistencias.index')
            ->with('success', 'Asistencia registrada correctamente.');
    }

    /**
     * Formulario de edición.
     */
    public function edit(Attendance $attendance): View
    {
        return view('editar_asistencia', [
            'attendance' => $attendance,
            'users' => User::where('is_admin', false)->orderBy('name')->get(),
            'courses' => Course::orderBy('nombre')->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    /**
     * Actualiza una asistencia existente.
     */
    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $validated = $request->validate($this->rules($request, $attendance), $this->messages);

        $attendance->update($validated);

        return redirect()->route('asistencias.index')
            ->with('success', 'Asistencia actualizada correctamente.');
    }

    /**
     * Elimina una asistencia.
     */
    public function destroy(Attendance $attendance): RedirectResponse
    {
        $attendance->delete();

        return redirect()->route('asistencias.index')
            ->with('success', 'Asistencia eliminada correctamente.');
    }
}

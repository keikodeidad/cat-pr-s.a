<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($this->admin);
    }

    private function course(string $codigo = 'APW-101'): Course
    {
        return Course::create([
            'codigo' => $codigo,
            'nombre' => 'Arquitectura y Programación Web',
            'ciclo' => 'IV Semestre',
        ]);
    }

    public function test_el_listado_de_asistencias_responde(): void
    {
        $this->get(route('asistencias.index'))->assertOk();
    }

    public function test_se_registra_una_asistencia_valida(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $course = $this->course();

        $this->post(route('asistencias.store'), [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'date' => '2026-11-26',
            'status' => 'Presente',
        ])->assertRedirect(route('asistencias.index'));

        $this->assertDatabaseHas('attendances', [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'date' => '2026-11-26',
            'status' => 'Presente',
        ]);
    }

    public function test_rechaza_un_estado_invalido(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $course = $this->course();

        $this->post(route('asistencias.store'), [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'date' => '2026-11-26',
            'status' => 'Enfermo',
        ])->assertSessionHasErrors('status');
    }

    public function test_rechaza_ids_de_relaciones_inexistentes(): void
    {
        $this->post(route('asistencias.store'), [
            'user_id' => 99999,
            'course_id' => 99999,
            'date' => '2026-11-26',
            'status' => 'Presente',
        ])->assertSessionHasErrors(['user_id', 'course_id']);
    }

    public function test_rechaza_un_administrador_como_estudiante(): void
    {
        $course = $this->course('APW-102');

        $this->post(route('asistencias.store'), [
            'user_id' => $this->admin->id,
            'course_id' => $course->id,
            'date' => '2026-11-26',
            'status' => 'Presente',
        ])->assertSessionHasErrors('user_id');
    }

    public function test_no_permite_duplicar_asistencia_del_mismo_dia(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $course = $this->course();

        Attendance::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'date' => '2026-11-26',
            'status' => 'Presente',
        ]);

        $this->post(route('asistencias.store'), [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'date' => '2026-11-26',
            'status' => 'Falta',
        ])->assertSessionHasErrors();
    }

    public function test_filtra_por_fecha(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $course = $this->course();

        Attendance::create([
            'user_id' => $student->id, 'course_id' => $course->id,
            'date' => '2026-11-25', 'status' => 'Presente',
        ]);
        Attendance::create([
            'user_id' => $student->id, 'course_id' => $course->id,
            'date' => '2026-11-26', 'status' => 'Falta',
        ]);

        $this->get(route('asistencias.index', ['fecha' => '2026-11-25']))
            ->assertOk()
            ->assertSee('2026-11-25')
            ->assertDontSee('2026-11-26');
    }

    public function test_puede_actualizar_y_eliminar_una_asistencia(): void
    {
        $student = User::factory()->create(['is_admin' => false]);
        $course = $this->course();

        $attendance = Attendance::create([
            'user_id' => $student->id, 'course_id' => $course->id,
            'date' => '2026-11-26', 'status' => 'Presente',
        ]);

        $this->put(route('asistencias.update', $attendance), [
            'user_id' => $student->id, 'course_id' => $course->id,
            'date' => '2026-11-26', 'status' => 'Justificado',
        ])->assertRedirect(route('asistencias.index'));

        $this->assertDatabaseHas('attendances', ['id' => $attendance->id, 'status' => 'Justificado']);

        $this->delete(route('asistencias.destroy', $attendance))
            ->assertRedirect(route('asistencias.index'));

        $this->assertDatabaseMissing('attendances', ['id' => $attendance->id]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_el_listado_de_cursos_responde(): void
    {
        $this->get(route('cursos.index'))->assertOk();
    }

    public function test_se_registra_un_curso(): void
    {
        $this->post(route('cursos.store'), [
            'codigo' => 'APW-201',
            'nombre' => 'Arquitectura de Plataformas',
            'ciclo' => 'V Semestre',
        ])->assertRedirect(route('cursos.index'));

        $this->assertDatabaseHas('cursos', ['codigo' => 'APW-201']);
    }

    public function test_rechaza_codigo_duplicado(): void
    {
        Course::create([
            'codigo' => 'APW-301',
            'nombre' => 'Base de Datos',
            'ciclo' => 'V Semestre',
        ]);

        $this->post(route('cursos.store'), [
            'codigo' => 'APW-301',
            'nombre' => 'Otro curso',
            'ciclo' => 'VI Semestre',
        ])->assertSessionHasErrors('codigo');
    }

    public function test_actualizar_curso_con_su_propio_codigo_es_valido(): void
    {
        $course = Course::create([
            'codigo' => 'APW-401',
            'nombre' => 'Redes',
            'ciclo' => 'VI Semestre',
        ]);

        $this->put(route('cursos.update', $course), [
            'codigo' => 'APW-401',
            'nombre' => 'Redes y Comunicaciones',
            'ciclo' => 'VI Semestre',
        ])->assertRedirect(route('cursos.index'));

        $this->assertDatabaseHas('cursos', ['nombre' => 'Redes y Comunicaciones']);
    }

    public function test_se_puede_eliminar_un_curso(): void
    {
        $course = Course::create([
            'codigo' => 'APW-501',
            'nombre' => 'Sistemas Operativos',
            'ciclo' => 'III Semestre',
        ]);

        $this->delete(route('cursos.destroy', $course))
            ->assertRedirect(route('cursos.index'));

        $this->assertDatabaseMissing('cursos', ['id' => $course->id]);
    }
}

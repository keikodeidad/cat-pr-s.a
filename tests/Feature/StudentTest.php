<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($this->admin);
    }

    public function test_el_listado_solo_muestra_estudiantes(): void
    {
        $student = User::factory()->create([
            'is_admin' => false,
            'email' => 'estudiante@tec.edu.pe',
        ]);

        $this->get(route('estudiantes.index'))
            ->assertOk()
            ->assertSee($student->email)
            ->assertDontSee($this->admin->email);
    }

    public function test_registra_estudiante_con_contrasena_temporal(): void
    {
        $this->post(route('estudiantes.store'), [
            'name' => 'Ana María Torres',
            'email' => 'ana@tec.edu.pe',
        ])->assertRedirect(route('estudiantes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'ana@tec.edu.pe',
            'is_admin' => false,
        ]);
    }

    public function test_rechaza_correo_duplicado(): void
    {
        User::factory()->create(['email' => 'duplicado@tec.edu.pe']);

        $this->post(route('estudiantes.store'), [
            'name' => 'Otro Estudiante',
            'email' => 'duplicado@tec.edu.pe',
        ])->assertSessionHasErrors('email');
    }

    public function test_no_permite_editar_un_administrador_desde_estudiantes(): void
    {
        $this->get(route('estudiantes.edit', $this->admin))->assertNotFound();

        $this->put(route('estudiantes.update', $this->admin), [
            'name' => 'Administrador Modificado',
            'email' => $this->admin->email,
        ])->assertNotFound();

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'name' => $this->admin->name,
        ]);
    }

    public function test_no_permite_eliminar_un_administrador_desde_estudiantes(): void
    {
        $this->delete(route('estudiantes.destroy', $this->admin))->assertNotFound();

        $this->assertModelExists($this->admin);
    }
}

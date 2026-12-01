<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_la_pantalla_de_login_es_publica(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_un_visitante_es_redirigido_al_login(): void
    {
        $this->get('/asistencias')->assertRedirect('/login');
        $this->get('/cursos')->assertRedirect('/login');
        $this->get('/estudiantes')->assertRedirect('/login');
    }

    public function test_un_administrador_puede_ingresar(): void
    {
        $admin = $this->admin();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('asistencias.index'));

        $this->get('/asistencias')->assertOk();
    }

    public function test_credenciales_incorrectas_son_rechazadas(): void
    {
        $admin = $this->admin();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'clave-erronea',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_un_estudiante_no_puede_ingresar_al_panel(): void
    {
        $student = User::factory()->create(['is_admin' => false]);

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_el_logout_cierra_la_sesion(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_un_administrador_puede_cambiar_su_clave(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/perfil/cambiar-clave', [
                'current_password' => 'password',
                'password' => 'NuevaClave123!',
                'password_confirmation' => 'NuevaClave123!',
            ])
            ->assertRedirect(route('asistencias.index'));

        $this->assertTrue(password_verify('NuevaClave123!', $admin->fresh()->password));
    }

    public function test_el_login_bloquea_demasiados_intentos_fallidos(): void
    {
        $credenciales = [
            'email' => 'bloqueado@tec.edu.pe',
            'password' => 'clave-erronea',
        ];

        for ($intento = 1; $intento <= 5; $intento++) {
            $this->post('/login', $credenciales)->assertSessionHasErrors('email');
        }

        $this->post('/login', $credenciales)->assertTooManyRequests();
    }
}

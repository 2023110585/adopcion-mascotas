<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavegacionTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol): User
    {
        return User::factory()->create(['role' => $rol]);
    }

    public function test_invitado_es_enviado_al_login_en_rutas_privadas(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/adoptante/catalogo')->assertRedirect('/login');
    }

    public function test_adoptante_recibe_403_en_vistas_de_admin(): void
    {
        $this->actingAs($this->usuario('adoptante'))->get('/admin/mascotas')->assertForbidden();
    }

    public function test_admin_recibe_403_en_vistas_de_adoptante(): void
    {
        $this->actingAs($this->usuario('admin'))->get('/adoptante/solicitudes')->assertForbidden();
    }

    public function test_cada_usuario_accede_a_su_panel(): void
    {
        $this->actingAs($this->usuario('admin'))->get('/admin')->assertOk();
        $this->actingAs($this->usuario('adoptante'))->get('/adoptante')->assertOk();
    }

    public function test_registro_crea_adoptante_aunque_se_envie_otro_rol(): void
    {
        $this->post('/register', [
            'name' => 'Prueba', 'email' => 'prueba@test.com',
            'password' => 'Clave12345', 'password_confirmation' => 'Clave12345',
            'role' => 'admin',
        ])->assertRedirect('/adoptante');

        $this->assertDatabaseHas('users', ['email' => 'prueba@test.com', 'role' => 'adoptante']);
    }
}

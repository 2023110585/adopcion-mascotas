<?php

namespace Tests\Feature;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSolicitudesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function solicitud(string $estadoMascota = 'Disponible', string $estado = 'Pendiente'): Solicitud
    {
        $u = User::factory()->create(['role' => 'adoptante']);
        $m = Mascota::create([
            'nombre' => 'Rocky', 'especie' => 'Perro', 'raza' => 'Labrador', 'edad_meses' => 48,
            'sexo' => 'Macho', 'tamano' => 'Grande', 'estado' => $estadoMascota, 'descripcion' => 'Activo',
        ]);

        return Solicitud::create([
            'user_id' => $u->id, 'mascota_id' => $m->id, 'telefono' => '987654321', 'direccion' => 'Jr. Lima 1',
            'vivienda' => 'Casa', 'experiencia' => 'Sí', 'motivo' => 'Quiero adoptar con responsabilidad', 'estado' => $estado,
        ]);
    }

    public function test_listado_muestra_solicitudes_reales(): void
    {
        $s = $this->solicitud();

        $this->actingAs($this->admin())->get('/admin/solicitudes')
            ->assertOk()->assertSee($s->user->name)->assertSee('Rocky');
    }

    public function test_aceptar_cambia_estado_de_solicitud_y_mascota(): void
    {
        $s = $this->solicitud();

        $this->actingAs($this->admin())->patch("/admin/solicitudes/{$s->id}/aceptar")
            ->assertRedirect("/admin/solicitudes/{$s->id}");

        $this->assertDatabaseHas('solicitudes', ['id' => $s->id, 'estado' => 'Aceptada']);
        $this->assertDatabaseHas('mascotas', ['id' => $s->mascota_id, 'estado' => 'En proceso']);
    }

    public function test_rechazar_no_cambia_el_estado_de_la_mascota(): void
    {
        $s = $this->solicitud();

        $this->actingAs($this->admin())->patch("/admin/solicitudes/{$s->id}/rechazar");

        $this->assertDatabaseHas('solicitudes', ['id' => $s->id, 'estado' => 'Rechazada']);
        $this->assertDatabaseHas('mascotas', ['id' => $s->mascota_id, 'estado' => 'Disponible']);
    }

    public function test_no_se_puede_evaluar_una_solicitud_ya_evaluada(): void
    {
        $s = $this->solicitud('Disponible', 'Rechazada');

        $this->actingAs($this->admin())->patch("/admin/solicitudes/{$s->id}/aceptar")
            ->assertSessionHasErrors('estado');

        $this->assertDatabaseHas('solicitudes', ['id' => $s->id, 'estado' => 'Rechazada']);
    }

    public function test_no_se_acepta_solicitud_de_mascota_adoptada(): void
    {
        $s = $this->solicitud('Adoptada');

        $this->actingAs($this->admin())->patch("/admin/solicitudes/{$s->id}/aceptar")
            ->assertSessionHasErrors('estado');
    }

    public function test_adoptante_recibe_403_al_evaluar_solicitudes(): void
    {
        $s = $this->solicitud();
        $adoptante = User::factory()->create(['role' => 'adoptante']);

        $this->actingAs($adoptante)->patch("/admin/solicitudes/{$s->id}/aceptar")->assertForbidden();
        $this->assertDatabaseHas('solicitudes', ['id' => $s->id, 'estado' => 'Pendiente']);
    }
}

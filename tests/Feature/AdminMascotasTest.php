<?php

namespace Tests\Feature;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMascotasTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function datos(array $extra = []): array
    {
        return array_merge([
            'nombre' => 'Toby', 'especie' => 'Perro', 'raza' => 'Beagle', 'edad_meses' => 18,
            'sexo' => 'Macho', 'tamano' => 'Mediano', 'estado' => 'Disponible', 'descripcion' => 'Curioso y enérgico',
        ], $extra);
    }

    private function mascota(): Mascota
    {
        return Mascota::create($this->datos());
    }

    public function test_admin_registra_mascota_en_base_de_datos(): void
    {
        $this->actingAs($this->admin())->post('/admin/mascotas', $this->datos())
            ->assertRedirect('/admin/mascotas');

        $this->assertDatabaseHas('mascotas', ['nombre' => 'Toby', 'raza' => 'Beagle']);
    }

    public function test_registro_con_datos_invalidos_muestra_errores(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/mascotas', $this->datos(['nombre' => '', 'especie' => 'Dragón']))
            ->assertSessionHasErrors(['nombre', 'especie']);

        $this->assertDatabaseCount('mascotas', 0);
    }

    public function test_admin_actualiza_estado_de_mascota(): void
    {
        $m = $this->mascota();

        $this->actingAs($this->admin())->put("/admin/mascotas/{$m->id}", $this->datos(['estado' => 'Adoptada']))
            ->assertRedirect('/admin/mascotas');

        $this->assertDatabaseHas('mascotas', ['id' => $m->id, 'estado' => 'Adoptada']);
    }

    public function test_admin_elimina_mascota_sin_solicitudes(): void
    {
        $m = $this->mascota();

        $this->actingAs($this->admin())->delete("/admin/mascotas/{$m->id}")->assertRedirect('/admin/mascotas');

        $this->assertDatabaseMissing('mascotas', ['id' => $m->id]);
    }

    public function test_no_se_elimina_mascota_con_solicitudes(): void
    {
        $m = $this->mascota();
        $u = User::factory()->create(['role' => 'adoptante']);
        Solicitud::create(['user_id' => $u->id, 'mascota_id' => $m->id, 'telefono' => '987654321',
            'direccion' => 'x', 'vivienda' => 'Casa', 'experiencia' => 'No', 'motivo' => 'motivo', 'estado' => 'Pendiente']);

        $this->actingAs($this->admin())->delete("/admin/mascotas/{$m->id}")->assertSessionHasErrors('eliminar');

        $this->assertDatabaseHas('mascotas', ['id' => $m->id]);
    }

    public function test_adoptante_no_puede_gestionar_mascotas(): void
    {
        $adoptante = User::factory()->create(['role' => 'adoptante']);

        $this->actingAs($adoptante)->post('/admin/mascotas', $this->datos())->assertForbidden();
        $this->assertDatabaseCount('mascotas', 0);
    }

    public function test_panel_admin_muestra_cifras_reales(): void
    {
        $this->mascota();

        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Mascotas disponibles');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Entrevista;
use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEntrevistasTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function solicitud(string $estado = 'Aceptada', ?User $user = null): Solicitud
    {
        $user ??= User::factory()->create(['role' => 'adoptante']);
        $m = Mascota::create([
            'nombre' => 'Misu', 'especie' => 'Gato', 'raza' => 'Siamés', 'edad_meses' => 12,
            'sexo' => 'Hembra', 'tamano' => 'Pequeño', 'estado' => 'En proceso', 'descripcion' => 'Tranquila',
        ]);

        return Solicitud::create([
            'user_id' => $user->id, 'mascota_id' => $m->id, 'telefono' => '987654321', 'direccion' => 'x',
            'vivienda' => 'Casa', 'experiencia' => 'Sí', 'motivo' => 'Quiero darle un hogar', 'estado' => $estado,
        ]);
    }

    private function datos(Solicitud $s, array $extra = []): array
    {
        return array_merge([
            'solicitud_id' => $s->id, 'fecha' => now()->addDay()->format('Y-m-d'),
            'hora' => '10:30', 'tipo' => 'Visita al refugio', 'observaciones' => 'Traer DNI',
        ], $extra);
    }

    public function test_admin_programa_entrevista_para_solicitud_aceptada(): void
    {
        $s = $this->solicitud();

        $this->actingAs($this->admin())->post('/admin/entrevistas', $this->datos($s))
            ->assertRedirect('/admin/entrevistas');

        $this->assertDatabaseHas('entrevistas', ['solicitud_id' => $s->id, 'tipo' => 'Visita al refugio']);
    }

    public function test_no_se_programa_entrevista_para_solicitud_pendiente(): void
    {
        $s = $this->solicitud('Pendiente');

        $this->actingAs($this->admin())->post('/admin/entrevistas', $this->datos($s))
            ->assertSessionHasErrors('solicitud_id');

        $this->assertDatabaseCount('entrevistas', 0);
    }

    public function test_no_se_permite_fecha_pasada(): void
    {
        $s = $this->solicitud();

        $this->actingAs($this->admin())
            ->post('/admin/entrevistas', $this->datos($s, ['fecha' => now()->subDay()->format('Y-m-d')]))
            ->assertSessionHasErrors('fecha');
    }

    public function test_una_solicitud_solo_tiene_una_entrevista(): void
    {
        $s = $this->solicitud();
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/entrevistas', $this->datos($s));

        $this->actingAs($admin)->post('/admin/entrevistas', $this->datos($s))
            ->assertSessionHasErrors('solicitud_id');

        $this->assertDatabaseCount('entrevistas', 1);
    }

    public function test_adoptante_ve_su_entrevista_en_mis_solicitudes(): void
    {
        $adoptante = User::factory()->create(['role' => 'adoptante']);
        $s = $this->solicitud('Aceptada', $adoptante);
        Entrevista::create(['solicitud_id' => $s->id, 'fecha' => now()->addDays(2), 'hora' => '09:00', 'tipo' => 'Visita al hogar']);

        $this->actingAs($adoptante)->get('/adoptante/solicitudes')
            ->assertOk()->assertSee('Visita al hogar');
    }

    public function test_adoptante_recibe_403_en_entrevistas_del_admin(): void
    {
        $adoptante = User::factory()->create(['role' => 'adoptante']);

        $this->actingAs($adoptante)->get('/admin/entrevistas')->assertForbidden();
    }
}

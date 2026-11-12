<?php

namespace Tests\Feature;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuloAdoptanteTest extends TestCase
{
    use RefreshDatabase;

    private function adoptante(): User
    {
        return User::factory()->create(['role' => 'adoptante']);
    }

    private function mascota(array $extra = []): Mascota
    {
        return Mascota::create(array_merge([
            'nombre' => 'Firulais', 'especie' => 'Perro', 'raza' => 'Mestizo',
            'edad_meses' => 24, 'sexo' => 'Macho', 'tamano' => 'Mediano',
            'estado' => 'Disponible', 'descripcion' => 'Juguetón',
        ], $extra));
    }

    private function datosSolicitud(Mascota $m, array $extra = []): array
    {
        return array_merge([
            'mascota_id' => $m->id, 'telefono' => '987654321', 'direccion' => 'Jr. Lima 123',
            'vivienda' => 'Casa', 'experiencia' => 'Sí',
            'motivo' => 'Quiero darle un hogar lleno de cariño.', 'acepta' => '1',
        ], $extra);
    }

    public function test_catalogo_muestra_solo_mascotas_disponibles(): void
    {
        $this->mascota(['nombre' => 'Disponible1']);
        $this->mascota(['nombre' => 'Adoptada1', 'estado' => 'Adoptada']);

        $this->actingAs($this->adoptante())->get('/adoptante/catalogo')
            ->assertOk()->assertSee('Disponible1')->assertDontSee('Adoptada1');
    }

    public function test_catalogo_filtra_por_especie(): void
    {
        $this->mascota(['nombre' => 'Perrito']);
        $this->mascota(['nombre' => 'Gatito', 'especie' => 'Gato']);

        $this->actingAs($this->adoptante())->get('/adoptante/catalogo?especie=Gato')
            ->assertOk()->assertSee('Gatito')->assertDontSee('Perrito');
    }

    public function test_adoptante_registra_solicitud_en_base_de_datos(): void
    {
        $user = $this->adoptante();
        $m = $this->mascota();

        $this->actingAs($user)->post('/adoptante/solicitudes', $this->datosSolicitud($m))
            ->assertRedirect('/adoptante/solicitudes');

        $this->assertDatabaseHas('solicitudes', [
            'user_id' => $user->id, 'mascota_id' => $m->id, 'estado' => 'Pendiente',
        ]);
    }

    public function test_solicitud_con_datos_invalidos_muestra_errores(): void
    {
        $m = $this->mascota();

        $this->actingAs($this->adoptante())
            ->post('/adoptante/solicitudes', $this->datosSolicitud($m, ['telefono' => '123', 'motivo' => 'corto']))
            ->assertSessionHasErrors(['telefono', 'motivo']);

        $this->assertDatabaseCount('solicitudes', 0);
    }

    public function test_no_se_puede_solicitar_dos_veces_la_misma_mascota(): void
    {
        $user = $this->adoptante();
        $m = $this->mascota();
        $this->actingAs($user)->post('/adoptante/solicitudes', $this->datosSolicitud($m));

        $this->actingAs($user)->post('/adoptante/solicitudes', $this->datosSolicitud($m))
            ->assertSessionHasErrors('mascota_id');

        $this->assertDatabaseCount('solicitudes', 1);
    }

    public function test_no_se_puede_solicitar_mascota_adoptada(): void
    {
        $m = $this->mascota(['estado' => 'Adoptada']);

        $this->actingAs($this->adoptante())->post('/adoptante/solicitudes', $this->datosSolicitud($m))
            ->assertSessionHasErrors('mascota_id');
    }

    public function test_mis_solicitudes_solo_muestra_las_propias(): void
    {
        $yo = $this->adoptante();
        $otro = $this->adoptante();
        $propia = $this->mascota(['nombre' => 'MiMascota']);
        $ajena = $this->mascota(['nombre' => 'MascotaAjena']);
        foreach ([[$yo, $propia], [$otro, $ajena]] as [$u, $m]) {
            Solicitud::create(['user_id' => $u->id, 'mascota_id' => $m->id, 'telefono' => '987654321',
                'direccion' => 'x', 'vivienda' => 'Casa', 'experiencia' => 'No', 'motivo' => 'm', 'estado' => 'Pendiente']);
        }

        $this->actingAs($yo)->get('/adoptante/solicitudes')
            ->assertOk()->assertSee('MiMascota')->assertDontSee('MascotaAjena');
    }

    public function test_perfil_guarda_los_datos(): void
    {
        $user = $this->adoptante();

        $this->actingAs($user)->put('/adoptante/perfil', [
            'name' => 'Nuevo Nombre', 'telefono' => '912345678', 'direccion' => 'Av. Perú 456',
        ])->assertRedirect('/adoptante/perfil');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nuevo Nombre', 'telefono' => '912345678']);
    }

    public function test_admin_no_puede_entrar_al_modulo_del_adoptante(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/adoptante/catalogo')->assertForbidden();
    }
}

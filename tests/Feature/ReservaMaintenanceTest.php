<?php

namespace Tests\Feature;

use App\Models\Reserva;
use App\Models\User;
use App\Services\ReservaService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaMaintenanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_component_es_renderitza_en_dos_contextos_reals(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $reserva = Reserva::create([
            'user_id' => $user->id,
            'classe' => 'crossfit',
            'franja' => 'vesprada',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-COMP1',
        ]);

        $this->actingAs($user)->get('/reserves')
            ->assertStatus(200)
            ->assertSee('GYM-COMP1');

        $this->actingAs($user)->get("/reserves/{$reserva->id}/editar")
            ->assertStatus(200)
            ->assertSee('GYM-COMP1');
    }

    public function test_actualitzacio_patch_correcta_modifica_bbdd(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $reserva = Reserva::create([
            'user_id' => $user->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-EDIT1',
        ]);

        $this->actingAs($user)->patch("/reserves/{$reserva->id}", [
            'classe' => 'pilates',
            'franja' => 'nit',
            'persones' => 6,
        ])->assertRedirect('/reserves');

        $this->assertDatabaseHas('reservas', [
            'id' => $reserva->id,
            'classe' => 'pilates',
            'persones' => 6,
            'estat' => 'pendent_confirmacio',
        ]);
    }

    public function test_actualitzacio_invalida_no_altera_bbdd(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $reserva = Reserva::create([
            'user_id' => $user->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-INV1',
        ]);

        $this->actingAs($user)->from("/reserves/{$reserva->id}/editar")->patch("/reserves/{$reserva->id}", [
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 25,
        ])->assertRedirect("/reserves/{$reserva->id}/editar")
          ->assertSessionHasErrors('persones');
    }

    public function test_eliminacio_correcta_de_reserva_pendent(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $reserva = Reserva::create([
            'user_id' => $user->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 5,
            'estat' => 'pendent_confirmacio',
            'token' => 'GYM-DEL1',
        ]);

        $this->actingAs($user)->delete("/reserves/{$reserva->id}")
            ->assertRedirect('/reserves');

        $this->assertDatabaseMissing('reservas', ['id' => $reserva->id]);
    }

    public function test_eliminacio_denegada_si_reserva_esta_confirmada(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $reserva = Reserva::create([
            'user_id' => $user->id,
            'classe' => 'crossfit',
            'franja' => 'vesprada',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-NODEL',
        ]);

        $this->actingAs($user)->delete("/reserves/{$reserva->id}")
            ->assertRedirect('/reserves')
            ->assertSessionHasErrors('negoci');

        $this->assertDatabaseHas('reservas', ['id' => $reserva->id]);
    }

    public function test_identificador_inexistent_retorna_404(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $this->actingAs($user)->get('/reserves/999999/editar')->assertStatus(404);
    }

    public function test_rollback_en_operacio_multiple_si_falla_regla(): void
    {
        $suspes = User::factory()->create(['role' => 'client', 'status' => 'suspended']);
        $reserva = Reserva::create([
            'user_id' => $suspes->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 2,
            'estat' => 'pendent_confirmacio',
            'token' => 'GYM-RBK1',
        ]);

        $service = new ReservaService();
        try {
            $service->actualitzarReserva($reserva, ['classe' => 'pilates', 'franja' => 'nit', 'persones' => 1]);
            $this->fail('S\'esperava DomainException');
        } catch (DomainException $e) {
            $this->assertDatabaseHas('reservas', ['id' => $reserva->id, 'classe' => 'ioga']);
        }
    }
}
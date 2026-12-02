<?php

namespace Tests\Feature;

use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuari_actiu_pot_crear_reserva_i_es_guarda_en_bbdd(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);

        $response = $this->actingAs($user)->post('/reserves', [
            'classe' => 'crossfit',
            'franja' => 'vesprada',
            'persones' => 2,
        ]);

        $response->assertRedirect('/reserves');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reservas', [
            'user_id' => $user->id,
            'classe' => 'crossfit',
            'estat' => 'confirmada',
        ]);
    }

    public function test_usuari_suspes_no_pot_crear_reserva_sense_efectes_en_bbdd(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'suspended']);

        $response = $this->actingAs($user)->post('/reserves', [
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 1,
        ]);

        $response->assertRedirect('/reserves');
        $response->assertSessionHasErrors('negoci');
        $this->assertSame(0, Reserva::count());
    }
}
<?php

namespace Tests\Feature;

use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReservaAuthPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_correcte_i_incorrecte(): void
    {
        $user = User::factory()->create([
            'email' => 'client@gymconnect.test',
            'password' => Hash::make('password'),
            'role' => 'client',
            'status' => 'active',
        ]);

        // 1. Login incorrecte
        $this->from('/login')->post('/login', [
            'email' => 'client@gymconnect.test',
            'password' => 'clau-erronia',
        ])->assertRedirect('/login')
          ->assertSessionHasErrors('email');
        $this->assertGuest();

        // 2. Login correcte
        $this->post('/login', [
            'email' => 'client@gymconnect.test',
            'password' => 'password',
        ])->assertRedirect('/reserves');
        $this->assertAuthenticatedAs($user);
    }

    public function test_convidat_no_pot_accedir_a_accions_protegides(): void
    {
        $owner = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $reserva = Reserva::create([
            'user_id' => $owner->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 4,
            'estat' => 'pendent_confirmacio',
            'token' => 'GYM-AUTH1',
        ]);

        $this->post('/reserves', ['classe' => 'ioga', 'franja' => 'mati', 'persones' => 1])
            ->assertRedirect('/login');
        $this->get("/reserves/{$reserva->id}/editar")->assertRedirect('/login');
        $this->patch("/reserves/{$reserva->id}", ['classe' => 'nit'])->assertRedirect('/login');
        $this->delete("/reserves/{$reserva->id}")->assertRedirect('/login');

        $this->assertSame(1, Reserva::count());
    }

    public function test_usuari_autoritzat_executa_accio_i_autenticat_no_autoritzat_rep_403(): void
    {
        $propietari = User::factory()->create(['role' => 'client', 'status' => 'active']);
        $altreClient = User::factory()->create(['role' => 'client', 'status' => 'active']);

        $reserva = Reserva::create([
            'user_id' => $propietari->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 5,
            'estat' => 'pendent_confirmacio',
            'token' => 'GYM-POL1',
        ]);

        // 1. Segon usuari autenticat sense permís rep 403 i BBDD no canvia
        $this->actingAs($altreClient)
            ->patch("/reserves/{$reserva->id}", [
                'classe' => 'pilates',
                'franja' => 'nit',
                'persones' => 2,
            ])->assertStatus(403);

        $this->actingAs($altreClient)
            ->delete("/reserves/{$reserva->id}")
            ->assertStatus(403);

        $this->assertDatabaseHas('reservas', [
            'id' => $reserva->id,
            'classe' => 'ioga',
        ]);

        // 2. Propietari autoritzat sí pot editar i eliminar
        $this->actingAs($propietari)
            ->patch("/reserves/{$reserva->id}", [
                'classe' => 'pilates',
                'franja' => 'nit',
                'persones' => 4,
            ])->assertRedirect('/reserves');

        $this->assertDatabaseHas('reservas', [
            'id' => $reserva->id,
            'classe' => 'pilates',
        ]);

        $this->actingAs($propietari)
            ->delete("/reserves/{$reserva->id}")
            ->assertRedirect('/reserves');

        $this->assertDatabaseMissing('reservas', ['id' => $reserva->id]);
    }

    public function test_logout_invalida_sessio_i_bloqueja_acces_posterior(): void
    {
        $user = User::factory()->create(['role' => 'client', 'status' => 'active']);

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();

        $this->post('/reserves', [
            'classe' => 'crossfit',
            'franja' => 'vesprada',
            'persones' => 2,
        ])->assertRedirect('/login');
    }
}
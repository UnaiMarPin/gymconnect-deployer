<?php

namespace Tests\Feature;

use App\Mail\AvisReservaActualitzada;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReservaEventMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_accio_valida_envia_un_unic_correu_al_destinatari(): void
    {
        Mail::fake();

        $propietari = User::factory()->create([
            'name' => 'Clara Clienta',
            'email' => 'client@gymconnect.test',
            'role' => 'client',
            'status' => 'active',
        ]);

        $reserva = Reserva::create([
            'user_id' => $propietari->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-MAIL1',
        ]);

        $this->actingAs($propietari)
            ->patch("/reserves/{$reserva->id}", [
                'classe' => 'crossfit',
                'franja' => 'vesprada',
                'persones' => 2,
            ])->assertRedirect('/reserves');

        Mail::assertSentCount(1);
        Mail::assertSent(AvisReservaActualitzada::class, function (AvisReservaActualitzada $mail) {
            return $mail->hasTo('client@gymconnect.test')
                && str_contains($mail->render(), 'GYM-MAIL1')
                && str_contains($mail->render(), 'Crossfit');
        });
    }

    public function test_error_de_validacio_no_emet_correu(): void
    {
        Mail::fake();

        $propietari = User::factory()->create([
            'email' => 'client@gymconnect.test',
            'role' => 'client',
            'status' => 'active',
        ]);

        $reserva = Reserva::create([
            'user_id' => $propietari->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-ERR1',
        ]);

        $this->actingAs($propietari)
            ->from("/reserves/{$reserva->id}/editar")
            ->patch("/reserves/{$reserva->id}", [ 'classe' => 'ioga', 'franja' => 'mati', 'persones' => 99, ])->assertRedirect("/reserves/{$reserva->id}/editar")
              ->assertSessionHasErrors('persones');

        $this->assertDatabaseHas('reservas', [
            'id' => $reserva->id,
            'persones' => 2,
        ]);

        Mail::assertNothingSent();
    }

    public function test_acces_denegat_403_no_emet_correu_ni_altera_bbdd(): void
    {
        Mail::fake();

        $propietari = User::factory()->create([
            'email' => 'client@gymconnect.test',
            'role' => 'client',
            'status' => 'active',
        ]);

        $intrus = User::factory()->create([
            'email' => 'altre@gymconnect.test',
            'role' => 'client',
            'status' => 'active',
        ]);

        $reserva = Reserva::create([
            'user_id' => $propietari->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-403M',
        ]);

        $this->actingAs($intrus)
            ->patch("/reserves/{$reserva->id}", [
                'classe' => 'pilates',
                'franja' => 'nit',
                'persones' => 1,
            ])->assertStatus(403);

        $this->assertDatabaseHas('reservas', [
            'id' => $reserva->id,
            'classe' => 'ioga',
        ]);

        Mail::assertNothingSent();
    }
}

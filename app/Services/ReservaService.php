<?php

namespace App\Services;

use App\Events\ReservaActualitzada;
use App\Models\Reserva;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservaService
{
    public function crearReserva(User $user, array$dades): Reserva
    {
        if ($user->status === 'suspended') {
            throw new DomainException('Operació denegada: el teu compte està suspès i no pot fer reserves.');
        }

        $estat = ((int)$dades['persones'] > 3) ? 'pendent_confirmacio' : 'confirmada';

        return DB::transaction(function () use ($user, $dades,$estat) {
            return Reserva::create([
                'user_id' => $user->id,
                'classe' => $dades['classe'],
                'franja' => $dades['franja'],
                'persones' => (int) $dades['persones'],
                'estat' => $estat,
                'token' => 'GYM-' . strtoupper(Str::random(5)),
            ]);
        });
    }

    public function actualitzarReserva(Reserva $reserva, array$dades): Reserva
    {
        $reserva->loadMissing('user');

        if ($reserva->user->status === 'suspended') {
            throw new DomainException('Operació denegada: el titular de la reserva està suspès.');
        }

        $nouEstat = ((int)$dades['persones'] > 3) ? 'pendent_confirmacio' : 'confirmada';

        $actualitzada = DB::transaction(function () use ($reserva,$dades, $nouEstat) {$reserva->update([
                'classe' => $dades['classe'],
                'franja' => $dades['franja'],
                'persones' => (int) $dades['persones'],
                'estat' => $nouEstat,
            ]);

            return $reserva->fresh('user');
        });

        event(new ReservaActualitzada($actualitzada));

        return $actualitzada;
    }

    public function eliminarReserva(Reserva $reserva): void
    {
        if ($reserva->estat === 'confirmada') {
            throw new DomainException('Operació denegada: no es pot eliminar una reserva ja confirmada.');
        }

        DB::transaction(function () use ($reserva) {$reserva->delete();
        });
    }
}

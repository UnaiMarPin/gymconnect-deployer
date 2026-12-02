<?php

namespace App\Listeners;

use App\Events\ReservaActualitzada;
use App\Mail\AvisReservaActualitzada;
use Illuminate\Support\Facades\Mail;

class EnviaCorreuReservaActualitzada
{
    public function handle(ReservaActualitzada $event): void
    {
        $reserva =$event->reserva->loadMissing('user');
        $destinatari =$reserva->user->email;

        Mail::to($destinatari)->send(new AvisReservaActualitzada($reserva));
    }
}

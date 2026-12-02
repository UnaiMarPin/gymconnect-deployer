<?php

namespace App\Mail;

use App\Models\Reserva;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AvisReservaActualitzada extends Mailable
{
    use Queueable, SerializesModels;

    public Reserva $reserva;

    public function __construct(Reserva $reserva)
    {
        $this->reserva =$reserva;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'GymConnect: Reserva ' . $this->reserva->token . ' actualitzada',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reserva-actualitzada',
        );
    }
}

<?php

namespace App\Policies;

use App\Models\Reserva;
use App\Models\User;

class ReservaPolicy
{
    public function update(User $user, Reserva $reserva): bool
    {
        if ($user->id === $reserva->user_id) {
            return true;
        }

        return $user->role === 'gestor';
    }

    public function delete(User $user, Reserva $reserva): bool
    {
        if ($user->id === $reserva->user_id) {
            return true;
        }

        return $user->role === 'gestor';
    }
}

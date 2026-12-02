<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Reserva;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cas Usuari (Client actiu amb reserva confirmada i pendent)
        $client = User::create([
            'name' => 'Unai Martínez',
            'email' => 'client@gymconnect.test',
            'password' => Hash::make('1234'),
            'role' => 'client',
            'status' => 'active',
        ]);

        Reserva::create([
            'user_id' => $client->id,
            'classe' => 'crossfit',
            'franja' => 'vesprada',
            'persones' => 2,
            'estat' => 'confirmada',
            'token' => 'GYM-1001',
        ]);

        Reserva::create([
            'user_id' => $client->id,
            'classe' => 'ioga',
            'franja' => 'mati',
            'persones' => 5,
            'estat' => 'pendent_confirmacio',
            'token' => 'GYM-1002',
        ]);

        // 2. Cas Gestor (Monitor / Administrador del centre)
        $gestor = User::create([
            'name' => 'Laura Gestora',
            'email' => 'gestor@gymconnect.test',
            'password' => Hash::make('1234'),
            'role' => 'gestor',
            'status' => 'active',
        ]);

        Reserva::create([
            'user_id' => $gestor->id,
            'classe' => 'pilates',
            'franja' => 'nit',
            'persones' => 1,
            'estat' => 'confirmada',
            'token' => 'GYM-2001',
        ]);

        // 3. Cas Denegat (Usuari suspès amb reserva rebutjada)
        $denegat = User::create([
            'name' => 'Marc Suspès',
            'email' => 'denegat@gymconnect.test',
            'password' => Hash::make('1234'),
            'role' => 'client',
            'status' => 'suspended',
        ]);

        Reserva::create([
            'user_id' => $denegat->id,
            'classe' => 'crossfit',
            'franja' => 'mati',
            'persones' => 1,
            'estat' => 'rebutjada',
            'token' => 'GYM-9999',
        ]);
    }
}

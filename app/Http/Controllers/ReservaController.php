<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Services\ReservaService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReservaController extends Controller
{
    public function index()
    {
        $reserves = Reserva::with('user')->orderByDesc('id')->get();

        return view('reserves.index', [
            'reserves' => $reserves,
        ]);
    }

    public function store(Request $request, ReservaService $reservaService)
    {
        $validated = $request->validate([
            'classe' => ['required', 'in:crossfit,ioga,pilates'],
            'franja' => ['required', 'in:mati,vesprada,nit'],
            'persones' => ['required', 'integer', 'min:1', 'max:10'],
        ], [
            'persones.min' => 'El nombre de persones ha de ser com a mínim 1.',
            'persones.max' => 'No es poden reservar més de 10 persones per classe.',
            'persones.integer' => 'El nombre de persones ha de ser un número enter.',
            'classe.in' => 'La classe seleccionada no és vàlida.',
            'franja.in' => 'La franja horària seleccionada no és vàlida.',
        ]);

        try {
            $reserva = $reservaService->crearReserva($request->user(), $validated);

            return redirect()
                ->route('reserves.index')
                ->with('success', "Reserva {$reserva->token} creada en estat: {$reserva->estat}");
        } catch (DomainException $e) {
            return redirect()
                ->route('reserves.index')
                ->withInput()
                ->withErrors(['negoci' => $e->getMessage()]);
        }
    }

    public function edit(Reserva $reserva)
    {
        Gate::authorize('update', $reserva);

        return view('reserves.edit', [
            'reserva' => $reserva->load('user'),
        ]);
    }

    public function update(Request $request, Reserva $reserva, ReservaService $reservaService)
    {
        Gate::authorize('update', $reserva);

        $validated = $request->validate([
            'classe' => ['required', 'in:crossfit,ioga,pilates'],
            'franja' => ['required', 'in:mati,vesprada,nit'],
            'persones' => ['required', 'integer', 'min:1', 'max:10'],
        ], [
            'persones.min' => 'El nombre de persones ha de ser com a mínim 1.',
            'persones.max' => 'No es poden reservar més de 10 persones per classe.',
            'persones.integer' => 'El nombre de persones ha de ser un número enter.',
            'classe.in' => 'La classe seleccionada no és vàlida.',
            'franja.in' => 'La franja horària seleccionada no és vàlida.',
        ]);

        try {
            $actualitzada = $reservaService->actualitzarReserva($reserva, $validated);

            return redirect()
                ->route('reserves.index')
                ->with('success', "Reserva {$actualitzada->token} actualitzada (nou estat: {$actualitzada->estat}).");
        } catch (DomainException $e) {
            return redirect()
                ->route('reserves.edit', $reserva)
                ->withInput()
                ->withErrors(['negoci' => $e->getMessage()]);
        }
    }

    public function destroy(Reserva $reserva, ReservaService $reservaService)
    {
        Gate::authorize('delete', $reserva);

        $token = $reserva->token;

        try {
            $reservaService->eliminarReserva($reserva);

            return redirect()
                ->route('reserves.index')
                ->with('success', "Reserva {$token} eliminada correctament de la BBDD.");
        } catch (DomainException $e) {
            return redirect()
                ->route('reserves.index')
                ->withErrors(['negoci' => $e->getMessage()]);
        }
    }
}
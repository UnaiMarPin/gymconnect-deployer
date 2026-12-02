<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>GymConnect — Editar Reserva {{ $reserva->token }}</title>
    <style>
        body { margin: 0; font-family: system-ui, sans-serif; background: #f1f5f9; color: #1e293b; }
        .navbar { background: #0f172a; color: white; padding: 16px 32px; display: flex; justify-content: space-between; }
        .navbar a { color: #e2e8f0; text-decoration: none; margin-left: 20px; }
        .container { max-width: 720px; margin: 36px auto; background: white; padding: 32px; border-radius: 12px; }
        .field { margin-bottom: 16px; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px; }
        select, input { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .actions { display: flex; gap: 12px; margin-top: 22px; }
        .btn-save { background: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .btn-cancel { background: #e2e8f0; color: #334155; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: 600; }
    </style>
</head>
<body>
    <nav class="navbar">
        <strong>🏋️ GymConnect</strong>
        <div>
            <a href="{{ route('home') }}">Inici</a>
            <a href="{{ route('reserves.index') }}">Gestió de Reserves</a>
        </div>
    </nav>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="margin: 0;">Editar Reserva</h1>
            <x-reserva-badge :estat="$reserva->estat" :token="$reserva->token" />
        </div>
        <p>Soci titular: <strong>{{ $reserva->user->name }}</strong> ({{ $reserva->user->status }})</p>
        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 14px; border-radius: 8px; margin-bottom: 18px;">
                <strong>⚠️ Error controlat:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('reserves.update', $reserva) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="field">
                <label>Classe</label>
                <select name="classe">
                    <option value="crossfit" {{ old('classe', $reserva->classe) === 'crossfit' ? 'selected' : '' }}>CrossFit</option>
                    <option value="ioga" {{ old('classe', $reserva->classe) === 'ioga' ? 'selected' : '' }}>Ioga</option>
                    <option value="pilates" {{ old('classe', $reserva->classe) === 'pilates' ? 'selected' : '' }}>Pilates</option>
                </select>
            </div>
            <div class="field">
                <label>Franja horària</label>
                <select name="franja">
                    <option value="mati" {{ old('franja', $reserva->franja) === 'mati' ? 'selected' : '' }}>Matí</option>
                    <option value="vesprada" {{ old('franja', $reserva->franja) === 'vesprada' ? 'selected' : '' }}>Vesprada</option>
                    <option value="nit" {{ old('franja', $reserva->franja) === 'nit' ? 'selected' : '' }}>Nit</option>
                </select>
            </div>
            <div class="field">
                <label>Nombre de persones (1-10)</label>
                <input type="number" name="persones" value="{{ old('persones', $reserva->persones) }}">
            </div>
            <div class="actions">
                <button type="submit" class="btn-save">Guardar Canvis (PATCH)</button>
                <a href="{{ route('reserves.index') }}" class="btn-cancel">Cancel·lar</a>
            </div>
        </form>
    </div>
</body>
</html>
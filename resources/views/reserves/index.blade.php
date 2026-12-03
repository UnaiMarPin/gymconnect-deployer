<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>GymConnect — Gestió de Reserves</title>
    <style>
        body { margin: 0; font-family: system-ui, sans-serif; background: #f1f5f9; color: #1e293b; }
        .navbar { background: #0f172a; color: white; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #e2e8f0; text-decoration: none; margin-left: 18px; }
        .container { max-width: 1020px; margin: 36px auto; background: white; padding: 32px; border-radius: 12px; }
        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 28px; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 6px; }
        select, input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { grid-column: span 3; background: #2563eb; color: white; border: none; padding: 11px; border-radius: 6px; font-weight: 600; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .btn-edit { background: #e0f2fe; color: #0369a1; text-decoration: none; padding: 5px 10px; border-radius: 5px; font-weight: 600; }
        .btn-del { background: #fee2e2; color: #b91c1c; border: none; padding: 5px 10px; border-radius: 5px; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <nav class="navbar">
        <strong>🏋️ GymConnect</strong>
        <div style="display: flex; align-items: center;">
            <a href="{{ route('home') }}">Inici</a>
            <a href="{{ route('reserves.index') }}">Reserves</a>
            @auth
                <span style="margin-left: 18px; color: #38bdf8; font-size: 0.9rem;">👤 {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin-left: 14px;">
                    @csrf
                    <button type="submit" style="background: #334155; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer;">Eixir</button>
                </form>
            @else
                <a href="{{ route('login') }}" style="background: #2563eb; padding: 6px 14px; border-radius: 6px;">Iniciar Sessió</a>
            @endauth
        </div>
    </nav>
    <div class="container">
        <h1>Gestió de Reserves de Classes</h1>
        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 14px; border-radius: 8px; margin-bottom: 18px;">
                ✅ {{ session('success') }}
            </div>
        @endif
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

        @auth
            <p style="color: #475569;">Nova reserva a nom de: <strong>{{ auth()->user()->name }}</strong></p>
            <form action="{{ route('reserves.store') }}" method="POST" class="form-grid">
                @csrf
                <div>
                    <label>Classe</label>
                    <select name="classe">
                        <option value="crossfit">CrossFit</option>
                        <option value="ioga">Ioga</option>
                        <option value="pilates">Pilates</option>
                    </select>
                </div>
                <div>
                    <label>Franja horària</label>
                    <select name="franja">
                        <option value="mati">Matí</option>
                        <option value="vesprada">Vesprada</option>
                        <option value="nit">Nit</option>
                    </select>
                </div>
                <div>
                    <label>Persones (1-10)</label>
                    <input type="number" name="persones" value="2">
                </div>
                <button type="submit" class="btn-submit">Confirmar Reserva</button>
            </form>
        @else
            <div style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
                🔒 Has d'<a href="{{ route('login') }}" style="font-weight: 700;">iniciar sessió</a> per crear, editar o eliminar reserves.
            </div>
        @endauth

        <h2>Reserves Registrades ({{ $reserves->count() }})</h2>
        <table>
            <thead>
                <tr>
                    <th>Estat i Token</th>
                    <th>Usuari</th>
                    <th>Classe</th>
                    <th>Franja</th>
                    <th>Persones</th>
                    <th>Accions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reserves as $reserva)
                    <tr>
                        <td><x-reserva-badge :estat="$reserva->estat" :token="$reserva->token" /></td>
                        <td>{{ $reserva->user->name }} ({{ $reserva->user->role }})</td>
                        <td>{{ ucfirst($reserva->classe) }}</td>
                        <td>{{ ucfirst($reserva->franja) }}</td>
                        <td>{{ $reserva->persones }}</td>
                        <td style="display: flex; gap: 8px;">
                            @can('update', $reserva)
                                <a href="{{ route('reserves.edit', $reserva) }}" class="btn-edit">Editar</a>
                            @endcan
                            @can('delete', $reserva)
                                <form action="{{ route('reserves.destroy', $reserva) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del">Eliminar</button>
                                </form>
                            @endcan
                            @cannot('update', $reserva)
                                <span style="color: #94a3b8; font-size: 0.82rem;">Només lectura</span>
                            @endcannot
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
<footer style="margin-top: 2rem; text-align: center; color: #64748b;">
    Desplegado automáticamente con Deployer por Unai Martínez Pinteño
</footer>
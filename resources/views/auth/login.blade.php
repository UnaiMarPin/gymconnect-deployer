<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sessió - GymConnect</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 480px; margin: 3rem auto; padding: 0 1rem; color: #1e293b; }
        .card { border: 1px solid #cbd5e1; border-radius: 10px; padding: 1.5rem; background: #f8fafc; }
        label { display: block; font-weight: 600; margin-top: 0.9rem; font-size: 0.9rem; }
        input { width: 100%; box-sizing: border-box; padding: 0.5rem; border: 1px solid #94a3b8; border-radius: 6px; margin-top: 0.3rem; }
        button { width: 100%; margin-top: 1.2rem; padding: 0.65rem; border: none; border-radius: 6px; background: #0f172a; color: #fff; font-weight: 600; cursor: pointer; }
        .alert-err { background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; padding: 0.8rem; border-radius: 8px; margin-bottom: 1rem; }
        .demo-box { margin-top: 1.2rem; font-size: 0.85rem; background: #e2e8f0; padding: 0.8rem; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>GymConnect · Accés</h1>

        @if ($errors->any())
            <div class="alert-err">
                <ul style="margin:0; padding-left:1.2rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Correu electrònic</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Contrasenya</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Entrar</button>
        </form>

        <div class="demo-box">
            <strong>Comptes demo (contrasenya: <code>1234</code>)</strong>
            <ul style="margin:0.4rem 0 0; padding-left:1.2rem;">
                <li><code>client@gymconnect.test</code> (Client actiu)</li>
                <li><code>gestor@gymconnect.test</code> (Gestor autoritzat)</li>
                <li><code>denegat@gymconnect.test</code> (Client suspès)</li>
            </ul>
        </div>
    </div>

    <p style="text-align:center; margin-top:1rem;"><a href="{{ route('reserves.index') }}">Tornar a reserves</a></p>
</body>
</html>
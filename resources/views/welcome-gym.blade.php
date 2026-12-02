<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymConnect — Plataforma de Reserves</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', system-ui, sans-serif; background: #f1f5f9; color: #1e293b; }
        .navbar { background: #0f172a; color: white; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #e2e8f0; text-decoration: none; margin-left: 20px; font-weight: 500; }
        .navbar a:hover { color: #38bdf8; }
        .hero { max-width: 860px; margin: 48px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(15,23,42,0.06); }
        .badge { display: inline-block; background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 999px; font-size: 0.85rem; font-weight: 600; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin: 28px 0; }
        .card { background: #f8fafc; border: 1px solid #e2e8f0; padding: 18px; border-radius: 8px; }
        .btn { display: inline-block; background: #2563eb; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; }
        .btn:hover { background: #1d4ed8; }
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

    <main class="hero">
        <span class="badge">● Sistema operatiu · MySQL connectat</span>
        <h1 style="margin: 14px 0 8px; font-size: 2rem;">Benvingut a GymConnect</h1>
        <p style="color: #475569; line-height: 1.6;">
            Plataforma de reserva de classes dirigides (CrossFit, Ioga i Pilates) desenvolupada sobre Laravel amb separació d'arquitectura per capes.
        </p>

        <div class="grid">
            <div class="card">
                <h3 style="margin-top: 0;">⚡ Reserva Ràpida</h3>
                <p style="font-size: 0.9rem; color: #64748b;">Confirmació automàtica per a grups de fins a 3 persones.</p>
            </div>
            <div class="card">
                <h3 style="margin-top: 0;">📋 Control d'Aforament</h3>
                <p style="font-size: 0.9rem; color: #64748b;">Assignació d'estat pendent per a grups de 4 a 10 assistents.</p>
            </div>
            <div class="card">
                <h3 style="margin-top: 0;">🛡️ Validació d'Estat</h3>
                <p style="font-size: 0.9rem; color: #64748b;">Verificació activa de socis abans de confirmar cap plaça.</p>
            </div>
        </div>

        <a href="{{ route('reserves.index') }}" class="btn">Anar al Panell de Reserves →</a>
    </main>
</body>
</html>

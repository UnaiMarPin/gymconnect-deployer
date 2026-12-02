<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymConnect R3 - Inici</title>
</head>
<body style="font-family: system-ui; padding: 40px; background: #f4f6f8;">
    <div style="max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h1 style="color: #2b3e50;">GymConnect (Arquitectura Laravel)</h1>
        <p><strong>Estat del sistema:</strong> {{ $estat }}</p>
        <p><strong>Fase:</strong> {{ $versio }}</p>
        <p><a href="/health">Comprovar Healthcheck JSON</a></p>
    </div>
</body>
</html>
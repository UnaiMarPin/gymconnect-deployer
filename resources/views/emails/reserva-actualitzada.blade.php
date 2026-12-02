<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Avís de Reserva Actualitzada</title>
</head>
<body style="font-family: system-ui, sans-serif; color: #1e293b;">
    <h2>Hola, {{ $reserva->user->name }}</h2>
    <p>La teua reserva en <strong>GymConnect</strong> s'ha actualitzat correctament:</p>
    <ul>
        <li><strong>Codi de reserva:</strong> {{ $reserva->token }}</li>
        <li><strong>Classe:</strong> {{ ucfirst($reserva->classe) }}</li>
        <li><strong>Franja:</strong> {{ ucfirst($reserva->franja) }}</li>
        <li><strong>Persones:</strong> {{ $reserva->persones }}</li>
        <li><strong>Nou estat:</strong> {{ $reserva->estat }}</li>
    </ul>
</body>
</html>

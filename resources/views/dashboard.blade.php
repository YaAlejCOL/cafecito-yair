<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-black text-light">
<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3">Panel de {{ config('app.name') }}</h1>
            <p class="text-secondary mb-0">Bienvenido, {{ auth()->user()->name }} · Rol: {{ auth()->user()->role->nombre }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light" type="submit">Cerrar sesión</button>
        </form>
    </div>
</main>
</body>
</html>
@props(['title' => 'Marichan Maid Café'])

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}?v={{ time() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<x-navbar />

<!-- BARRA DE INSTAGRAM -->
    <a href="https://www.instagram.com/marichan_maidcafe_fsa/"
    target="_blank"
    rel="noopener noreferrer"
    class="instagram-bar">

        <i class="bi bi-instagram"></i>
        <span>Síguenos en Instagram!</span>

    </a>

<main class="flex-fill">
    {{ $slot }}
</main>

<x-footer />

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/estilos.js') }}"></script>

</body>
</html>
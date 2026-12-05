<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Follow Paws | Citas' }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  @livewireStyles
</head>
<body class="dashboard-body" data-modulo="citas">
  {{ $slot }}
  @livewireScripts
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Follow Paws | Acceso' }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
  @livewireStyles
</head>
<body class="pagina-login">
  <main class="login-shell">
    <section class="login-visual" aria-label="Presentación de Follow Paws">
      <a class="marca marca-logo" href="{{ route('home') }}" aria-label="Follow Paws - Inicio">
        <img src="{{ asset('img/logo-followpaws.svg') }}" alt="Follow Paws: salud, cuidado, siempre">
      </a>
      <div class="login-texto">
        <h1>Bienvenido a <span>Follow Paws</span></h1>
        <p>Gestiona las citas, vacunas y el historial clínico de tus mascotas en un solo lugar.</p>
      </div>
      <img class="login-foto" src="{{ asset('img/hero-mascotas.png') }}" alt="Un perro y un gato juntos">
    </section>

    <section class="login-panel">
      <a class="marca marca-logo login-logo" href="{{ route('home') }}" aria-label="Follow Paws - Inicio">
        <img src="{{ asset('img/logo-followpaws.svg') }}" alt="Follow Paws">
      </a>

      {{ $slot }}
    </section>
  </main>

  @livewireScripts
</body>
</html>
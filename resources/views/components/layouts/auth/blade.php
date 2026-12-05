<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Follow Paws | Iniciar sesión</title>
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
        <h1>Bienvenido de nuevo a <span>Follow Paws</span></h1>
        <p>Inicia sesión para consultar las citas, vacunas y el historial clínico de tus mascotas.</p>
      </div>
      <img class="login-foto" src="{{ asset('img/hero-mascotas.png') }}" alt="Un perro y un gato juntos">
    </section>

    <section class="login-panel" aria-labelledby="titulo-login">
      <a class="marca marca-logo login-logo" href="{{ route('home') }}" aria-label="Follow Paws - Inicio">
        <img src="{{ asset('img/logo-followpaws.svg') }}" alt="Follow Paws">
      </a>
      
      {{ $slot }}
    </section>
  </main>

  @livewireScripts
  <script>
    // Script ligero solo para el botón "Mostrar / Ocultar" contraseña
    document.addEventListener('click', function (e) {
      if (e.target && e.target.id === 'verClave') {
        const input = document.getElementById('clave');
        const esPassword = input.type === 'password';
        input.type = esPassword ? 'text' : 'password';
        e.target.textContent = esPassword ? 'Ocultar' : 'Mostrar';
        e.target.setAttribute('aria-pressed', esPassword);
      }
    });
  </script>
</body>
</html>
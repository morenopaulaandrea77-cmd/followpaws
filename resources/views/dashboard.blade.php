<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Follow Paws | Dashboard</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body class="dashboard-body" data-modulo="dashboard">
  <a class="saltar" href="#contenido">Saltar al contenido</a>
  <div class="dashboard-layout">
    <aside class="sidebar">
      <a class="marca marca-logo sidebar-logo" href="{{ route('dashboard') }}" aria-label="Follow Paws - Panel">
        <img src="{{ asset('img/logo-followpaws-claro.svg') }}" alt="Follow Paws">
      </a>
      <nav aria-label="Menú del panel">
        <ul>
          <li>
            <a class="activo" aria-current="page" href="{{ route('dashboard') }}">
              <img src="{{ asset('img/ico-panel-claro.svg') }}" alt="">Dashboard
            </a>
          </li>
          <li>
            <a href="{{ route('citas') }}">
              <img src="{{ asset('img/ico-cita-claro.svg') }}" alt="">Citas
            </a>
          </li>
          <li>
            <a href="{{ route('vacunas') }}">
              <img src="{{ asset('img/ico-vacuna-claro.svg') }}" alt="">Vacunas
            </a>
          </li>
          <li>
            <a href="#historial">
              <img src="{{ asset('img/ico-historial-claro.svg') }}" alt="">Historial clínico
            </a>
          </li>
          <li>
            <a href="{{ route('pets') }}">
              <img src="{{ asset('img/ico-mascota-claro.svg') }}" alt="">Mascotas
            </a>
          </li>
          <li>
            <a href="#nuevo-registro">
              <img src="{{ asset('img/ico-registro-claro.svg') }}" alt="">Nuevo registro
            </a>
          </li>
        </ul>
      </nav>
      <div class="sidebar-footer">
        <span class="avatar" aria-hidden="true">
          {{ strtoupper(substr(auth()->user()->name ?? 'LG', 0, 2)) }}
        </span>
        <div>
          <strong>{{ auth()->user()->name ?? 'Laura Gómez' }}</strong>
          <small>Tutor/a</small>
        </div>
      </div>
    </aside>

    <div class="dashboard-contenido">
      <header class="dashboard-header">
        <div>
          <strong>Follow Paws</strong>
          <span class="texto-suave">Panel del tutor</span>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
          <span id="saludoUsuario">Hola, {{ auth()->user()->name ?? 'tutor' }}</span>
          <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button id="cerrarSesion" class="boton boton-pequeno boton-secundario" type="submit">
              Cerrar sesión
            </button>
          </form>
        </div>
      </header>

      <main id="contenido" class="dashboard-main">
        <section class="dashboard-hero" aria-labelledby="titulo-panel">
          <div>
            <h1 id="titulo-panel">¡Hola de nuevo, <span id="nombreHero">{{ auth()->user()->name ?? 'tutor' }}</span>!</h1>
            <p>Revisa las próximas citas, el estado de las vacunas y el historial clínico de tus mascotas desde un solo lugar.</p>
            <a class="boton" href="{{ route('citas') }}">
              <img src="{{ asset('img/ico-cita-blanco.svg') }}" alt="">Ver mis citas
            </a>
          </div>
          <img src="{{ asset('img/hero-mascotas.png') }}" alt="Un perro y un gato juntos">
        </section>

        <section class="estadisticas" aria-label="Resumen">
          <article class="tarjeta estadistica">
            <span class="icono-circulo fondo-verde"><img src="{{ asset('img/ico-cita-verde.svg') }}" alt=""></span>
            <div><strong id="statProximaCita">-</strong><span>Próxima cita</span></div>
          </article>
          <article class="tarjeta estadistica">
            <span class="icono-circulo fondo-naranja"><img src="{{ asset('img/ico-mascota-naranja.svg') }}" alt=""></span>
            <div><strong id="statMascotas">-</strong><span>Mascotas registradas</span></div>
          </article>
          <article class="tarjeta estadistica">
            <span class="icono-circulo fondo-azul"><img src="{{ asset('img/ico-vacuna-azul.svg') }}" alt=""></span>
            <div><strong id="statVacunasDia">-</strong><span>Vacunas al día</span></div>
          </article>
          <article class="tarjeta estadistica">
            <span class="icono-circulo fondo-morado"><img src="{{ asset('img/ico-historial-morado.svg') }}" alt=""></span>
            <div><strong id="statVacunasRenovar">-</strong><span>Vacunas por renovar</span></div>
          </article>
        </section>

        <section id="citas" class="seccion-interna" aria-labelledby="titulo-proximas">
          <div class="titulo-con-accion">
            <h2 id="titulo-proximas">Próximas citas</h2>
            <a class="boton boton-pequeno boton-secundario" href="{{ route('citas') }}">Ver todas</a>
          </div>
          <div class="tabla-responsive">
            <table>
              <thead>
                <tr>
                  <th scope="col">Mascota</th>
                  <th scope="col">Fecha y hora</th>
                  <th scope="col">Motivo</th>
                  <th scope="col">Veterinario</th>
                  <th scope="col">Estado</th>
                </tr>
              </thead>
              <tbody id="tablaProximas"></tbody>
            </table>
          </div>
        </section>

        <section class="dashboard-cards tarjetas" aria-label="Módulos">
          <article id="m-citas" class="tarjeta">
            <span class="icono-circulo fondo-verde"><img src="{{ asset('img/ico-cita-verde.svg') }}" alt=""></span>
            <h2>Citas</h2>
            <p>Consulta y organiza las visitas al veterinario.</p>
            <a class="enlace-tarjeta" href="{{ route('citas') }}">Ir a citas</a>
          </article>
          <article id="vacunas" class="tarjeta">
            <span class="icono-circulo fondo-azul"><img src="{{ asset('img/ico-vacuna-azul.svg') }}" alt=""></span>
            <h2>Vacunas</h2>
            <p>Revisa el esquema de vacunación de cada mascota.</p>
            <a class="enlace-tarjeta" href="{{ route('vacunas') }}">Ir a vacunas</a>
          </article>
          <article id="historial" class="tarjeta">
            <span class="icono-circulo fondo-morado"><img src="{{ asset('img/ico-historial-morado.svg') }}" alt=""></span>
            <h2>Historial clínico</h2>
            <p>Consultas, exámenes y tratamientos en orden cronológico.</p>
            <a class="enlace-tarjeta" href="#historial">Ir al historial</a>
          </article>
          <article class="tarjeta">
            <span class="icono-circulo fondo-naranja"><img src="{{ asset('img/ico-mascota-naranja.svg') }}" alt=""></span>
            <h2>Mascotas</h2>
            <p>Datos básicos de todas tus mascotas.</p>
            <a class="enlace-tarjeta" href="{{ route('pets') }}">Ir a mascotas</a>
          </article>
        </section>

        <section id="nuevo-registro" class="seccion-interna panel-blanco">
          <div class="titulo-con-accion">
            <div>
              <h2>Registrar tutor y mascota</h2>
              <p>Completa el formulario de registro con validaciones: datos del tutor, de la mascota y acceso a la cuenta.</p>
            </div>
            <a class="boton" href="{{ route('pets') }}">
              <img src="{{ asset('img/ico-patita-blanco.svg') }}" alt="">Abrir formulario
            </a>
          </div>
        </section>
      </main>
    </div>
  </div>

 @if (file_exists(public_path('js/dashboard.js')))
  <script src="{{ asset('js/dashboard.js') }}"></script>
@endif
</body>
</html>
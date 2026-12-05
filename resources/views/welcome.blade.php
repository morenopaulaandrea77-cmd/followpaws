<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Follow Paws: gestiona las citas, vacunas y registros clínicos de tus mascotas en un solo lugar.">
  <title>Follow Paws | Inicio</title>
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">

</head>
<body>
  <a class="saltar" href="#contenido">Saltar al contenido</a>


  <header class="site-header">
    <div class="contenedor nav-wrap">
      <a class="marca marca-logo" href="index.html" aria-label="Follow Paws - Inicio">
        <img src="img/logo-followpaws.svg" alt="Follow Paws: salud, cuidado, siempre" width="204" height="52">
      </a>
      <nav aria-label="Navegación principal">
        <ul class="menu">
          <li><a class="activo" href="#inicio">Inicio</a></li>
          <li><a href="#nosotros">Nosotros</a></li>
          <li><a href="#servicios">Servicios</a></li>
          <li><a href="#contacto">Contacto</a></li>
          <li><a class="boton boton-pequeno" href="{{ route('login') }}"><img src="{{ asset('img/ico-usuario-blanco.svg') }}" alt="">Iniciar sesión</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="contenido">
    <!-- HERO -->
    <section id="inicio" class="hero" aria-labelledby="titulo-principal">
      <div class="contenedor hero-grid">
        <div class="hero-copy">
          <h1 id="titulo-principal">El cuidado de tu mascota, <span>siempre a tu alcance</span></h1>
          <p>Gestiona fácilmente las citas, vacunas y registro clínico de tus mascotas en un solo lugar.</p>
       <a class="boton boton-degradado" href="{{ route('login') }}">Agendar cita<img src="{{ asset('img/ico-cita-blanco.svg') }}" alt=""></a>
        </div>
        <div class="hero-media">
          <img class="foto" src="img/hero-mascotas.png" alt="Un perro golden retriever y un gato atigrado, juntos" width="844" height="692">
          <img class="deco deco-corazon" src="img/deco-corazon.svg" alt="">
          <img class="deco deco-pata-1" src="img/ico-patita-verde.svg" alt="">
          <img class="deco deco-pata-2" src="img/ico-patita-verde.svg" alt="">
          <img class="deco deco-pata-3" src="img/ico-patita-verde.svg" alt="">
        </div>
      </div>
    </section>

    <!-- SERVICIOS -->
    <section id="servicios" class="seccion" aria-labelledby="titulo-servicios">
      <div class="contenedor">
        <div class="encabezado-seccion centrado">
          <h2 id="titulo-servicios">Nuestros Servicios</h2>
          <p>Todo lo que tu mascota necesita, en un solo lugar.</p>
        </div>
        <div class="tarjetas tarjetas-servicios">
          <article class="tarjeta tarjeta-servicio">
            <div class="icono-circulo"><img src="img/ico-cita-negro.svg" alt=""></div>
            <h3>Citas Veterinarias</h3>
            <p>Agenda y gestiona las citas de tu mascota de forma rápida y sencilla.</p>
            <a class="enlace-flecha" href="login.html" aria-label="Ir a citas veterinarias"><img src="img/ico-flecha-negro.svg" alt=""></a>
          </article>
          <article class="tarjeta tarjeta-servicio">
            <div class="icono-circulo"><img src="img/ico-vacuna-negro.svg" alt=""></div>
            <h3>Vacunas</h3>
            <p>Mantén al día el esquema de vacunación de tu mascota.</p>
            <a class="enlace-flecha" href="login.html" aria-label="Ir a vacunas"><img src="img/ico-flecha-negro.svg" alt=""></a>
          </article>
          <article class="tarjeta tarjeta-servicio">
            <div class="icono-circulo"><img src="img/ico-historial-negro.svg" alt=""></div>
            <h3>Registro Clínico</h3>
            <p>Consulta el historial médico, tratamientos y evolución de tu mascota.</p>
            <a class="enlace-flecha" href="login.html" aria-label="Ir al registro clínico"><img src="img/ico-flecha-negro.svg" alt=""></a>
          </article>
          <article class="tarjeta tarjeta-servicio">
            <div class="icono-circulo"><img src="img/ico-mascota-corazon.svg" alt=""></div>
            <h3>Gestión de Mascotas</h3>
            <p>Registra y administra la información de tus mascotas.</p>
            <a class="enlace-flecha" href="login.html" aria-label="Ir a gestión de mascotas"><img src="img/ico-flecha-negro.svg" alt=""></a>
          </article>
        </div>
      </div>
    </section>

    <!-- NOSOTROS: ¿POR QUÉ FOLLOW PAWS? -->
    <section id="nosotros" class="porque" aria-labelledby="titulo-porque">
      <div class="contenedor">
        <div class="porque-cabecera">
          <div>
            <h2 id="titulo-porque">¿Por qué Follow paws?</h2>
            <p>Porque su bienestar también es su tranquilidad.</p>
          </div>
          <img class="porque-dibujo" src="img/deco-perro-corazon.svg" alt="">
        </div>
        <ul class="lista-beneficios">
          <li class="beneficio">
            <span class="icono-circulo"><img src="img/ico-escudo-negro.svg" alt=""></span>
            <div><h3>Información Organizada</h3><p>Todos los datos de tu mascota en un solo lugar.</p></div>
          </li>
          <li class="beneficio">
            <span class="icono-circulo"><img src="img/ico-corazon-negro.svg" alt=""></span>
            <div><h3>Seguimiento de la salud</h3><p>No te pierdas sus vacunas, controles y tratamientos.</p></div>
          </li>
          <li class="beneficio">
            <span class="icono-circulo"><img src="img/ico-reloj-negro.svg" alt=""></span>
            <div><h3>Fácil gestión de citas</h3><p>Agenda en minutos y recibe recordatorios.</p></div>
          </li>
          <li class="beneficio">
            <span class="icono-circulo"><img src="img/ico-candado-negro.svg" alt=""></span>
            <div><h3>Acceso rápido y seguro</h3><p>Tu información siempre protegida.</p></div>
          </li>
        </ul>
      </div>
    </section>

    <!-- CONTACTO -->
    <section id="contacto" class="seccion seccion-contacto" aria-labelledby="titulo-contacto">
      <div class="contenedor ancho-formulario panel-formulario">
        <div class="encabezado-seccion">
          <h2 id="titulo-contacto">Escríbenos</h2>
          <p>¿Tienes dudas sobre Follow Paws? Cuéntanos y te responderemos pronto.</p>
        </div>
        <form id="formContacto" novalidate>
          <div class="campo"><label for="nombre">Nombre</label><input id="nombre" name="nombre" type="text" minlength="3" autocomplete="name" required><small class="error" id="errorNombre"></small></div>
          <div class="campo"><label for="correo">Correo electrónico</label><input id="correo" name="correo" type="email" autocomplete="email" required><small class="error" id="errorCorreo"></small></div>
          <div class="campo"><label for="mensaje">Mensaje</label><textarea id="mensaje" name="mensaje" rows="4" minlength="10" required></textarea><small class="error" id="errorMensaje"></small></div>
          <button class="boton" type="submit">Enviar mensaje</button>
          <p id="contactoOk" class="mensaje-exito" role="status"></p>
        </form>
      </div>
    </section>

    <!-- LLAMADO A LA ACCIÓN -->
    <section class="banda-cta" aria-labelledby="titulo-cta">
      <img class="cta-perro" src="img/deco-perro-latido.svg" alt="">
      <img class="deco cta-pata-grande" src="img/ico-patita-negro.svg" alt="">
      <img class="deco cta-pata-media" src="img/ico-patita-verdeoscuro.svg" alt="">
      <div class="contenedor">
        <h2 id="titulo-cta">Cuida a tu mascota de una manera<br><img class="pata-inline" src="img/ico-patita-negro.svg" alt=""> más organizada. <img class="pata-inline" src="img/ico-patita-negro.svg" alt=""></h2>
        <a class="boton-cta" href="login.html"><span class="boton-cta-icono"><img src="img/ico-patita-cta.svg" alt=""></span>Comenzar ahora<img class="flecha" src="img/ico-flecha-negro.svg" alt=""></a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="contenedor">
      <div class="footer-grid">
        <a href="index.html" aria-label="Follow Paws - Inicio"><img class="logo" src="img/logo-followpaws-claro.svg" alt="Follow Paws: salud, cuidado, siempre"></a>
        <nav aria-label="Enlaces del pie de página">
          <ul>
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#nosotros">Nosotros</a></li>
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="#contacto">Contacto</a></li>
          </ul>
        </nav>
        <div>
          <h2>Síguenos en:</h2>
          <div class="redes">
            <a href="#" aria-label="Facebook"><img src="img/ico-facebook-blanco.svg" alt=""></a>
            <a href="#" aria-label="Instagram"><img src="img/ico-instagram-blanco.svg" alt=""></a>
            <a href="#" aria-label="YouTube"><img src="img/ico-youtube-blanco.svg" alt=""></a>
            <a href="#" aria-label="TikTok"><img src="img/ico-tiktok-blanco.svg" alt=""></a>
          </div>
        </div>
      </div>
      <p class="copyright">&copy; 2026 Follow Paws. Todos los derechos reservados.</p>
    </div>
  </footer>
  <script src="js/home.js"></script>
</body>
</html>

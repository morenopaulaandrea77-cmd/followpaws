
const enlacesMenu = document.querySelectorAll('.menu a[href^="#"]');
const secciones = [...enlacesMenu]
  .map(enlace => document.querySelector(enlace.getAttribute("href")))
  .filter(Boolean);

function actualizarMenu() {
  const referencia = window.scrollY + 160;
  // Se ordenan de arriba hacia abajo según su posición real en la página
  const ordenadas = [...secciones].sort((a, b) => a.offsetTop - b.offsetTop);
  let actual = ordenadas[0];
  ordenadas.forEach(seccion => {
    if (seccion.offsetTop <= referencia) actual = seccion;
  });
  // Al llegar al final de la página se marca la última sección (Contacto)
  if (window.innerHeight + window.scrollY >= document.body.scrollHeight - 4) {
    actual = ordenadas[ordenadas.length - 1];
  }
  enlacesMenu.forEach(enlace => {
    enlace.classList.toggle("activo", enlace.getAttribute("href") === `#${actual.id}`);
  });
}
window.addEventListener("scroll", actualizarMenu, { passive: true });
actualizarMenu();

// ---------- 2. FORMULARIO DE CONTACTO ----------
const formContacto = document.querySelector("#formContacto");
formContacto.addEventListener("submit", (evento) => {
  evento.preventDefault();
  const nombre = document.querySelector("#nombre");
  const correo = document.querySelector("#correo");
  const mensaje = document.querySelector("#mensaje");
  let valido = true;

  formContacto.querySelectorAll(".error").forEach(e => e.textContent = "");
  document.querySelector("#contactoOk").textContent = "";

  if (nombre.value.trim().length < 3) {
    document.querySelector("#errorNombre").textContent = "Escribe al menos 3 caracteres.";
    valido = false;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(correo.value.trim())) {
    document.querySelector("#errorCorreo").textContent = "Ingresa un correo válido, por ejemplo nombre@correo.com.";
    valido = false;
  }
  if (mensaje.value.trim().length < 10) {
    document.querySelector("#errorMensaje").textContent = "El mensaje debe tener al menos 10 caracteres.";
    valido = false;
  }
  if (valido) {
    document.querySelector("#contactoOk").textContent = "¡Mensaje enviado! Te responderemos pronto. (Este prototipo no envía datos a un servidor.)";
    formContacto.reset();
  }
});


const CORREO_DEMO = "tutor@followpaws.com";
const CLAVE_DEMO = "paws2026";

const formLogin = document.querySelector("#formLogin");
const usuario = document.querySelector("#usuario");
const clave = document.querySelector("#clave");
const errorUsuario = document.querySelector("#errorUsuario");
const errorClave = document.querySelector("#errorClave");
const errorLogin = document.querySelector("#errorLogin");
const verClave = document.querySelector("#verClave");

// Botón "Mostrar / Ocultar" contraseña
verClave.addEventListener("click", () => {
  const visible = clave.type === "text";
  clave.type = visible ? "password" : "text";
  verClave.textContent = visible ? "Mostrar" : "Ocultar";
  verClave.setAttribute("aria-pressed", String(!visible));
});

formLogin.addEventListener("submit", function (evento) {
  evento.preventDefault();

  errorUsuario.textContent = "";
  errorClave.textContent = "";
  errorLogin.textContent = "";
  usuario.removeAttribute("aria-invalid");
  clave.removeAttribute("aria-invalid");

  let valido = true;
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(usuario.value.trim())) {
    errorUsuario.textContent = "Ingresa un correo electrónico válido.";
    usuario.setAttribute("aria-invalid", "true");
    valido = false;
  }
  if (clave.value.length < 6) {
    errorClave.textContent = "La contraseña debe tener mínimo 6 caracteres.";
    clave.setAttribute("aria-invalid", "true");
    valido = false;
  }
  if (!valido) return;

  if (usuario.value.trim().toLowerCase() === CORREO_DEMO && clave.value === CLAVE_DEMO) {
    localStorage.setItem("followpawsSesion", "activa");
    localStorage.setItem("followpawsUsuario", "Laura");
    window.location.href = "dashboard.html";
  } else {
    errorLogin.textContent = "Correo o contraseña incorrectos. Usa las credenciales de práctica.";
  }
});

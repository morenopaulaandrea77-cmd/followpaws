


const formRegistro = document.querySelector("#formRegistro");

if (formRegistro) {
  const $ = (id) => document.getElementById(id);
  const LETRAS = "A-Za-zÁÉÍÓÚÜÑáéíóúüñ";

  // ---------- Utilidades de fecha ----------
  const hoy = new Date();
  hoy.setHours(0, 0, 0, 0);

  function aISO(fecha) {
    const m = String(fecha.getMonth() + 1).padStart(2, "0");
    const d = String(fecha.getDate()).padStart(2, "0");
    return `${fecha.getFullYear()}-${m}-${d}`;
  }
  function leerFecha(valor) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(valor)) return null;
    const fecha = new Date(`${valor}T00:00:00`);
    return Number.isNaN(fecha.getTime()) ? null : fecha;
  }
  function añosCumplidos(fecha) {
    let años = hoy.getFullYear() - fecha.getFullYear();
    const yaCumplio = hoy.getMonth() > fecha.getMonth() ||
      (hoy.getMonth() === fecha.getMonth() && hoy.getDate() >= fecha.getDate());
    return yaCumplio ? años : años - 1;
  }

  // Límites de los selectores de fecha del navegador
  const hace30 = new Date(hoy); hace30.setFullYear(hoy.getFullYear() - 30);
  $("fechaNacimiento").max = aISO(hoy);
  $("fechaNacimiento").min = "1900-01-01";
  $("fechaMascota").max = aISO(hoy);
  $("fechaMascota").min = aISO(hace30);

  // ---------- Reglas de validación ----------
  // Cada función devuelve un mensaje de error, o "" si el dato es correcto.
  const campos = [
    { id: "nombreCompleto", error: "errorNombreCompleto", validar() {
        const v = $("nombreCompleto").value.trim().replace(/\s+/g, " ");
        if (!v) return "Escribe tu nombre completo.";
        if (v.length < 5) return "El nombre debe tener mínimo 5 caracteres.";
        if (v.length > 60) return "El nombre no puede superar los 60 caracteres.";
        if (!new RegExp(`^[${LETRAS}]{2,}(?:[ '\\-][${LETRAS}]+)+$`).test(v)) return "Escribe nombre y apellido, solo con letras.";
        return "";
    }},
    { id: "fechaNacimiento", error: "errorFechaNacimiento", validar() {
        const v = $("fechaNacimiento").value;
        if (!v) return "Selecciona tu fecha de nacimiento.";
        const fecha = leerFecha(v);
        if (!fecha || fecha.getFullYear() < 1900) return "La fecha no es válida.";
        if (fecha > hoy) return "La fecha no puede ser futura.";
        if (añosCumplidos(fecha) < 18) return "El tutor debe ser mayor de 18 años.";
        return "";
    }},
    { id: "documento", error: "errorDocumento", validar() {
        const v = $("documento").value.trim();
        if (!v) return "Escribe tu documento de identidad.";
        if (!/^[0-9]{6,12}$/.test(v)) return "El documento debe tener entre 6 y 12 dígitos, sin puntos ni letras.";
        return "";
    }},
    { id: "telefono", error: "errorTelefono", validar() {
        const v = $("telefono").value.trim();
        if (!v) return "Escribe tu número de celular.";
        if (!/^3[0-9]{9}$/.test(v)) return "El celular debe tener 10 dígitos y empezar por 3.";
        return "";
    }},
    { id: "correoRegistro", error: "errorCorreoRegistro", validar() {
        const v = $("correoRegistro").value.trim();
        if (!v) return "Escribe tu correo electrónico.";
        if (v.length > 80 || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return "Ingresa un correo válido, por ejemplo nombre@correo.com.";
        return "";
    }},
    { id: "ciudad", error: "errorCiudad", validar() {
        return $("ciudad").value ? "" : "Selecciona tu ciudad.";
    }},
    { id: "nombreMascota", error: "errorNombreMascota", validar() {
        const v = $("nombreMascota").value.trim();
        if (!v) return "Escribe el nombre de la mascota.";
        if (v.length < 2 || v.length > 30) return "El nombre debe tener entre 2 y 30 caracteres.";
        if (!new RegExp(`^[${LETRAS}]+(?:[ '\\-][${LETRAS}]+)*$`).test(v)) return "Usa solo letras en el nombre de la mascota.";
        return "";
    }},
    { id: "especie", error: "errorEspecie", validar() {
        return $("especie").value ? "" : "Selecciona la especie de la mascota.";
    }},
    { id: "sexo", error: "errorSexo", grupo: "#grupoSexo", validar() {
        return formRegistro.querySelector('input[name="sexo"]:checked') ? "" : "Selecciona el sexo de la mascota.";
    }},
    { id: "fechaMascota", error: "errorFechaMascota", validar() {
        const v = $("fechaMascota").value;
        if (!v) return "Selecciona la fecha de nacimiento de la mascota.";
        const fecha = leerFecha(v);
        if (!fecha) return "La fecha no es válida.";
        if (fecha > hoy) return "La fecha no puede ser futura.";
        if (fecha < hace30) return "La fecha no puede ser de hace más de 30 años.";
        return "";
    }},
    { id: "peso", error: "errorPeso", validar() {
        const campo = $("peso");
        if (campo.validity.badInput) return "Escribe un número válido, por ejemplo 12.5.";
        if (campo.value === "") return "Escribe el peso aproximado en kilogramos.";
        const peso = Number(campo.value);
        if (peso < 0.1 || peso > 100) return "El peso debe estar entre 0,1 y 100 kg.";
        return "";
    }},
    { id: "observaciones", error: "errorObservaciones", validar() {
        const v = $("observaciones").value;
        if (v.length > 300) return "Máximo 300 caracteres.";
        if (/[<>]/.test(v)) return "No uses los caracteres < o >.";
        return "";
    }},
    { id: "servicios", error: "errorServicios", grupo: "#grupoServicios", validar() {
        return formRegistro.querySelector('input[name="servicios"]:checked') ? "" : "Selecciona al menos un servicio de interés.";
    }},
    { id: "claveRegistro", error: "errorClaveRegistro", validar() {
        const v = $("claveRegistro").value;
        if (!v) return "Crea una contraseña.";
        if (/\s/.test(v)) return "La contraseña no puede tener espacios.";
        if (v.length > 64) return "La contraseña no puede superar los 64 caracteres.";
        const faltan = [];
        if (v.length < 8) faltan.push("mínimo 8 caracteres");
        if (!/[a-z]/.test(v)) faltan.push("una minúscula");
        if (!/[A-Z]/.test(v)) faltan.push("una mayúscula");
        if (!/\d/.test(v)) faltan.push("un número");
        if (!/[^A-Za-z0-9]/.test(v)) faltan.push("un carácter especial");
        return faltan.length ? `Te falta: ${faltan.join(", ")}.` : "";
    }},
    { id: "confirmarClave", error: "errorConfirmarClave", validar() {
        const v = $("confirmarClave").value;
        if (!v) return "Confirma tu contraseña.";
        if (v !== $("claveRegistro").value) return "Las contraseñas no coinciden.";
        return "";
    }},
    { id: "terminos", error: "errorTerminos", validar() {
        return $("terminos").checked ? "" : "Debes aceptar los términos para continuar.";
    }}
];

  // ---------- Mostrar / limpiar errores ----------
  function elementoDe(campo) {
    return campo.grupo ? formRegistro.querySelector(campo.grupo) : $(campo.id);
  }
  function primerControl(campo) {
    return campo.grupo ? formRegistro.querySelector(`${campo.grupo} input`) : $(campo.id);
  }

  function validarCampo(campo) {
    const mensaje = campo.validar();
    $(campo.error).textContent = mensaje;
    if (campo.grupo) {
      const contenedor = formRegistro.querySelector(`${campo.grupo} .opciones`);
      contenedor.classList.toggle("invalido", Boolean(mensaje));
    } else {
      $(campo.id).setAttribute("aria-invalid", mensaje ? "true" : "false");
    }
    return !mensaje;
  }

  function limpiarTodo() {
    campos.forEach(campo => {
      $(campo.error).textContent = "";
      if (campo.grupo) formRegistro.querySelector(`${campo.grupo} .opciones`).classList.remove("invalido");
      else $(campo.id).removeAttribute("aria-invalid");
    });
    $("registroOk").hidden = true;
    actualizarFuerza();
    actualizarContador();
  }

  // ---------- Validación mientras se escribe ----------
  const campoPorControl = (control) => campos.find(c =>
    c.id === control.id || (c.grupo && control.name === c.id));

  // Al salir de un campo se valida
  formRegistro.addEventListener("focusout", (e) => {
    const campo = campoPorControl(e.target);
    if (campo && e.target.type !== "reset") validarCampo(campo);
  });
  // Si el campo ya tenía error, se revalida en vivo para que desaparezca al corregirlo
  function revalidarEnVivo(e) {
    const campo = campoPorControl(e.target);
    if (!campo) return;
    const conError = $(campo.error).textContent !== "";
    if (conError) validarCampo(campo);
    // Si cambia la contraseña y ya hay confirmación escrita, se compara de nuevo
    if (campo.id === "claveRegistro" && $("confirmarClave").value) validarCampo(campos.find(c => c.id === "confirmarClave"));
  }
  formRegistro.addEventListener("input", revalidarEnVivo);
  formRegistro.addEventListener("change", revalidarEnVivo);

  // Documento y celular: solo aceptan dígitos
  ["documento", "telefono"].forEach(id => {
    $(id).addEventListener("input", () => { $(id).value = $(id).value.replace(/\D/g, ""); });
  });

  // ---------- Funciones dinámicas ----------
  // 1) Contador de caracteres de observaciones
  function actualizarContador() {
    $("contadorObs").textContent = `${$("observaciones").value.length} / 300`;
  }
  $("observaciones").addEventListener("input", actualizarContador);

  // 2) Medidor de seguridad de la contraseña
  function actualizarFuerza() {
    const v = $("claveRegistro").value;
    const barra = $("barraFuerza");
    const texto = $("textoFuerza");
    if (!v) {
      barra.style.width = "0";
      texto.textContent = "Escribe una contraseña para ver su seguridad.";
      return;
    }
    let puntos = 0;
    if (v.length >= 8) puntos++;
    if (v.length >= 12) puntos++;
    if (/[a-z]/.test(v) && /[A-Z]/.test(v)) puntos++;
    if (/\d/.test(v)) puntos++;
    if (/[^A-Za-z0-9]/.test(v)) puntos++;
    const niveles = [
      { ancho: "20%", color: "#d92d20", texto: "Seguridad: muy débil" },
      { ancho: "40%", color: "#f04438", texto: "Seguridad: débil" },
      { ancho: "60%", color: "#f79009", texto: "Seguridad: media" },
      { ancho: "80%", color: "#4bb28c", texto: "Seguridad: buena" },
      { ancho: "100%", color: "#208c68", texto: "Seguridad: excelente" }
    ];
    const nivel = niveles[Math.max(0, puntos - 1)];
    barra.style.width = nivel.ancho;
    barra.style.background = nivel.color;
    texto.textContent = nivel.texto;
  }
  $("claveRegistro").addEventListener("input", actualizarFuerza);

  // 3) Mostrar / ocultar contraseñas
  $("mostrarClaves").addEventListener("change", (e) => {
    const tipo = e.target.checked ? "text" : "password";
    $("claveRegistro").type = tipo;
    $("confirmarClave").type = tipo;
  });

  // ---------- Envío del formulario ----------
  formRegistro.addEventListener("submit", function (evento) {
    evento.preventDefault();
    $("registroOk").hidden = true;

    let primerError = null;
    campos.forEach(campo => {
      if (!validarCampo(campo) && !primerError) primerError = primerControl(campo);
    });

    if (primerError) {                     // hay errores: NO se muestra el éxito
      primerError.focus();
      return;
    }

    // Todo es válido: se arma el mensaje antes de limpiar el formulario
    const tutor = $("nombreCompleto").value.trim().replace(/\s+/g, " ");
    const mascota = $("nombreMascota").value.trim();
    const especie = $("especie").value.toLowerCase();
    $("mensajeOk").textContent = `${tutor} quedó registrado(a) con su mascota ${mascota} (${especie}). Este prototipo no almacena información.`;

    reiniciando = true;
    formRegistro.reset();
    reiniciando = false;
    campos.forEach(campo => {              // limpia marcas de validación
      $(campo.error).textContent = "";
      if (campo.grupo) formRegistro.querySelector(`${campo.grupo} .opciones`).classList.remove("invalido");
      else $(campo.id).removeAttribute("aria-invalid");
    });
    actualizarFuerza();
    actualizarContador();
    $("registroOk").hidden = false;
    $("registroOk").scrollIntoView({ behavior: "smooth", block: "center" });
  });

  // Botón "Limpiar": borra datos, errores y el mensaje de éxito
  let reiniciando = false;
  formRegistro.addEventListener("reset", () => {
    if (reiniciando) return;
    setTimeout(limpiarTodo, 0);
  });
}

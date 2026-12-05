const hoy = new Date();
hoy.setHours(0, 0, 0, 0);

function aISO(fecha) {
  const m = String(fecha.getMonth() + 1).padStart(2, "0");
  const d = String(fecha.getDate()).padStart(2, "0");
  return `${fecha.getFullYear()}-${m}-${d}`;
}
function enDias(n) {
  const f = new Date(hoy);
  f.setDate(f.getDate() + n);
  return aISO(f);
}

const MASCOTAS = [
  { id: 1, nombre: "Max",  especie: "Perro",  raza: "Golden Retriever",   sexo: "Macho",  nacimiento: "2021-03-14", peso: 29.5 },
  { id: 2, nombre: "Luna", especie: "Gato",   raza: "Atigrado europeo",   sexo: "Hembra", nacimiento: "2022-08-02", peso: 4.2 },
  { id: 3, nombre: "Coco", especie: "Conejo", raza: "Cabeza de león",     sexo: "Macho",  nacimiento: "2024-01-20", peso: 1.6 }
];

const CITAS = [
  { id: 1, mascotaId: 1, fecha: enDias(5),   hora: "09:30", motivo: "Control general",        veterinario: "Dra. Sofía Rivas", estado: "Confirmada" },
  { id: 2, mascotaId: 2, fecha: enDias(12),  hora: "15:00", motivo: "Vacunación anual",       veterinario: "Dr. Andrés Mejía", estado: "Pendiente" },
  { id: 3, mascotaId: 3, fecha: enDias(20),  hora: "10:15", motivo: "Revisión dental",        veterinario: "Dra. Sofía Rivas", estado: "Confirmada" },
  { id: 4, mascotaId: 1, fecha: enDias(-30), hora: "11:00", motivo: "Desparasitación",        veterinario: "Dr. Andrés Mejía", estado: "Completada" },
  { id: 5, mascotaId: 2, fecha: enDias(-75), hora: "16:30", motivo: "Control de peso",        veterinario: "Dra. Sofía Rivas", estado: "Completada" },
  { id: 6, mascotaId: 3, fecha: enDias(-10), hora: "08:45", motivo: "Corte de uñas",          veterinario: "Dr. Andrés Mejía", estado: "Cancelada" }
];

const VACUNAS = [
  { mascotaId: 1, vacuna: "Rabia",                   aplicada: enDias(-320), proxima: enDias(45) },
  { mascotaId: 1, vacuna: "Parvovirus",              aplicada: enDias(-200), proxima: enDias(165) },
  { mascotaId: 1, vacuna: "Bordetella",              aplicada: enDias(-350), proxima: enDias(-5) },
  { mascotaId: 2, vacuna: "Triple felina",           aplicada: enDias(-150), proxima: enDias(215) },
  { mascotaId: 2, vacuna: "Rabia",                   aplicada: enDias(-180), proxima: enDias(185) },
  { mascotaId: 2, vacuna: "Leucemia felina",         aplicada: enDias(-355), proxima: enDias(10) },
  { mascotaId: 3, vacuna: "Mixomatosis",             aplicada: enDias(-90),  proxima: enDias(275) },
  { mascotaId: 3, vacuna: "Enfermedad hemorrágica",  aplicada: enDias(-90),  proxima: enDias(275) }
];

const HISTORIAL = [
  { mascotaId: 1, fecha: enDias(-30),  tipo: "Tratamiento", titulo: "Desparasitación interna",   detalle: "Dosis única según peso (29,5 kg). Repetir en 3 meses.", veterinario: "Dr. Andrés Mejía" },
  { mascotaId: 1, fecha: enDias(-140), tipo: "Consulta",    titulo: "Otitis leve en oído derecho", detalle: "Se recetaron gotas óticas durante 7 días. Evolución favorable.", veterinario: "Dra. Sofía Rivas" },
  { mascotaId: 1, fecha: enDias(-320), tipo: "Vacuna",      titulo: "Refuerzo antirrábico",       detalle: "Sin reacciones adversas. Próximo refuerzo en un año.", veterinario: "Dra. Sofía Rivas" },
  { mascotaId: 2, fecha: enDias(-75),  tipo: "Consulta",    titulo: "Control de peso",            detalle: "Peso estable en 4,2 kg. Se recomienda mantener la dieta actual.", veterinario: "Dra. Sofía Rivas" },
  { mascotaId: 2, fecha: enDias(-150), tipo: "Vacuna",      titulo: "Triple felina",              detalle: "Aplicación anual. Sin reacciones adversas.", veterinario: "Dr. Andrés Mejía" },
  { mascotaId: 2, fecha: enDias(-260), tipo: "Examen",      titulo: "Hemograma completo",         detalle: "Valores dentro de los rangos normales.", veterinario: "Dra. Sofía Rivas" },
  { mascotaId: 3, fecha: enDias(-90),  tipo: "Vacuna",      titulo: "Mixomatosis y hemorrágica",  detalle: "Primera dosis del esquema. Refuerzo anual.", veterinario: "Dr. Andrés Mejía" },
  { mascotaId: 3, fecha: enDias(-160), tipo: "Consulta",    titulo: "Primera revisión general",   detalle: "Dentadura y pelaje en buen estado. Dieta a base de heno y verduras.", veterinario: "Dra. Sofía Rivas" }
];

const modulo = document.body.dataset.modulo;

// ---------- Utilidades ----------
function formatearFecha(iso) {
  return new Date(`${iso}T00:00:00`).toLocaleDateString("es-CO", { day: "numeric", month: "short", year: "numeric" });
}
function formatearFechaCorta(iso) {
  return new Date(`${iso}T00:00:00`).toLocaleDateString("es-CO", { day: "numeric", month: "short" });
}
function buscarMascota(id) {
  return MASCOTAS.find(m => m.id === id);
}
function insignia(texto, clase) {
  return `<span class="insignia ${clase}">${texto}</span>`;
}
function calcularEdad(iso) {
  const nac = new Date(`${iso}T00:00:00`);
  let meses = (hoy.getFullYear() - nac.getFullYear()) * 12 + (hoy.getMonth() - nac.getMonth());
  if (hoy.getDate() < nac.getDate()) meses--;
  const años = Math.floor(meses / 12);
  if (años < 1) return `${meses} ${meses === 1 ? "mes" : "meses"}`;
  return `${años} ${años === 1 ? "año" : "años"}`;
}
function estadoCita(estado) {
  const clases = { Confirmada: "ok", Pendiente: "aviso", Completada: "neutro", Cancelada: "peligro" };
  return insignia(estado, clases[estado] || "neutro");
}
function estadoVacuna(v) {
  if (v.proxima < enDias(0)) return { texto: "Vencida", clase: "peligro" };
  if (v.proxima <= enDias(30)) return { texto: "Por renovar", clase: "aviso" };
  return { texto: "Al día", clase: "ok" };
}
function llenarFiltroMascotas() {
  const select = document.querySelector("#filtroMascota");
  if (!select) return;
  MASCOTAS.forEach(m => select.insertAdjacentHTML("beforeend", `<option value="${m.id}">${m.nombre} (${m.especie})</option>`));
}
function valorFiltroMascota() {
  const select = document.querySelector("#filtroMascota");
  return select && select.value ? Number(select.value) : null;
}
function escribirResumen(cantidad, singular, plural) {
  const resumen = document.querySelector("#resumen");
  if (resumen) resumen.textContent = `${cantidad} ${cantidad === 1 ? singular : plural}`;
}
function filaVacia(columnas, texto) {
  return `<tr><td class="vacio" colspan="${columnas}">${texto}</td></tr>`;
}

// ---------- Dashboard ----------
function dibujarDashboard() {
  const proximas = CITAS
    .filter(c => c.fecha >= enDias(0) && c.estado !== "Cancelada")
    .sort((a, b) => a.fecha.localeCompare(b.fecha));
  const alDia = VACUNAS.filter(v => estadoVacuna(v).clase === "ok").length;

  const statProximaCita = document.querySelector("#statProximaCita");
  const statMascotas = document.querySelector("#statMascotas");
  const statVacunasDia = document.querySelector("#statVacunasDia");
  const statVacunasRenovar = document.querySelector("#statVacunasRenovar");

  if (statProximaCita) statProximaCita.textContent = proximas.length ? formatearFechaCorta(proximas[0].fecha) : "Sin citas";
  if (statMascotas) statMascotas.textContent = MASCOTAS.length;
  if (statVacunasDia) statVacunasDia.textContent = alDia;
  if (statVacunasRenovar) statVacunasRenovar.textContent = VACUNAS.length - alDia;

  const cuerpo = document.querySelector("#tablaProximas");
  if (cuerpo) {
    cuerpo.innerHTML = proximas.length
      ? proximas.slice(0, 3).map(c => `<tr>
          <td><strong>${buscarMascota(c.mascotaId).nombre}</strong></td>
          <td>${formatearFecha(c.fecha)} · ${c.hora}</td>
          <td class="ancho">${c.motivo}</td>
          <td>${c.veterinario}</td>
          <td>${estadoCita(c.estado)}</td></tr>`).join("")
      : filaVacia(5, "No tienes citas próximas. ¡Agenda una!");
  }
}

// ---------- Citas ----------
function dibujarCitas() {
  const mascotaId = valorFiltroMascota();
  const periodo = document.querySelector("#filtroPeriodo").value;
  const lista = CITAS
    .filter(c => !mascotaId || c.mascotaId === mascotaId)
    .filter(c => periodo === "todas" || (periodo === "proximas" ? c.fecha >= enDias(0) : c.fecha < enDias(0)))
    .sort((a, b) => a.fecha.localeCompare(b.fecha));

  document.querySelector("#tablaCitas").innerHTML = lista.length
    ? lista.map(c => `<tr>
        <td>${formatearFecha(c.fecha)}</td><td>${c.hora}</td>
        <td><strong>${buscarMascota(c.mascotaId).nombre}</strong></td>
        <td class="ancho">${c.motivo}</td><td>${c.veterinario}</td><td>${estadoCita(c.estado)}</td></tr>`).join("")
    : filaVacia(6, "No hay citas con estos filtros.");
  escribirResumen(lista.length, "cita", "citas");
}

// ---------- Vacunas ----------
function dibujarVacunas() {
  const mascotaId = valorFiltroMascota();
  const lista = VACUNAS
    .filter(v => !mascotaId || v.mascotaId === mascotaId)
    .sort((a, b) => a.proxima.localeCompare(b.proxima));

  document.querySelector("#tablaVacunas").innerHTML = lista.length
    ? lista.map(v => {
        const e = estadoVacuna(v);
        return `<tr><td><strong>${buscarMascota(v.mascotaId).nombre}</strong></td><td>${v.vacuna}</td>
          <td>${formatearFecha(v.aplicada)}</td><td>${formatearFecha(v.proxima)}</td><td>${insignia(e.texto, e.clase)}</td></tr>`;
      }).join("")
    : filaVacia(5, "No hay vacunas registradas.");
  escribirResumen(lista.length, "vacuna", "vacunas");
}

// ---------- Historial clínico ----------
function dibujarHistorial() {
  const mascotaId = valorFiltroMascota();
  const tipo = document.querySelector("#filtroTipo").value;
  const clases = { Consulta: "info", Vacuna: "ok", Tratamiento: "aviso", Examen: "neutro" };
  const lista = HISTORIAL
    .filter(h => !mascotaId || h.mascotaId === mascotaId)
    .filter(h => tipo === "todos" || h.tipo === tipo)
    .sort((a, b) => b.fecha.localeCompare(a.fecha));

  document.querySelector("#listaHistorial").innerHTML = lista.length
    ? lista.map(h => `<li class="evento"><article class="tarjeta">
        <div class="evento-cabeza">${insignia(h.tipo, clases[h.tipo])}<h2>${h.titulo}</h2><time datetime="${h.fecha}">${formatearFecha(h.fecha)}</time></div>
        <p>${h.detalle}</p><small>${buscarMascota(h.mascotaId).nombre} · ${h.veterinario}</small></article></li>`).join("")
    : `<li class="vacio">No hay registros con estos filtros.</li>`;
  escribirResumen(lista.length, "registro", "registros");
}

// ---------- Mascotas ----------
function dibujarMascotas() {
  const texto = document.querySelector("#buscarMascota").value.trim().toLowerCase();
  const lista = MASCOTAS.filter(m => `${m.nombre} ${m.especie} ${m.raza}`.toLowerCase().includes(texto));

  document.querySelector("#listaMascotas").innerHTML = lista.length
    ? lista.map(m => {
        const clase = ["perro", "gato", "conejo"].includes(m.especie.toLowerCase()) ? m.especie.toLowerCase() : "otro";
        const proxima = CITAS.filter(c => c.mascotaId === m.id && c.fecha >= enDias(0) && c.estado !== "Cancelada")
          .sort((a, b) => a.fecha.localeCompare(b.fecha))[0];
        return `<article class="tarjeta mascota-card">
          <div class="mascota-cabeza"><span class="mascota-avatar ${clase}" aria-hidden="true">${m.nombre[0]}</span>
            <div><h2>${m.nombre}</h2><p class="texto-suave">${m.especie} · ${m.raza}</p></div></div>
          <dl class="mascota-datos">
            <div><dt>Edad</dt><dd>${calcularEdad(m.nacimiento)}</dd></div>
            <div><dt>Sexo</dt><dd>${m.sexo}</dd></div>
            <div><dt>Peso</dt><dd>${String(m.peso).replace(".", ",")} kg</dd></div>
            <div><dt>Próxima cita</dt><dd>${proxima ? formatearFecha(proxima.fecha) : "Sin agendar"}</dd></div>
          </dl></article>`;
      }).join("")
    : `<p class="vacio">No se encontraron mascotas con "${texto}".</p>`;
  escribirResumen(lista.length, "mascota", "mascotas");
}

// ---------- Arranque ----------
const modulos = {
  dashboard: { dibujar: dibujarDashboard },
  citas: { dibujar: dibujarCitas, filtros: ["#filtroMascota", "#filtroPeriodo"] },
  vacunas: { dibujar: dibujarVacunas, filtros: ["#filtroMascota"] },
  historial: { dibujar: dibujarHistorial, filtros: ["#filtroMascota", "#filtroTipo"] },
  mascotas: { dibujar: dibujarMascotas, filtros: ["#buscarMascota"] }
};

if (modulos[modulo]) {
  llenarFiltroMascotas();
  modulos[modulo].dibujar();
  (modulos[modulo].filtros || []).forEach(selector => {
    const control = document.querySelector(selector);
    if (control) {
      control.addEventListener(control.tagName === "INPUT" ? "input" : "change", modulos[modulo].dibujar);
    }
  });
}
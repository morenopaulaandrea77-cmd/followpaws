<?php

use App\Models\Cita;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;

new class extends Component {
    public string $filtroMascota = '';
    public string $filtroPeriodo = 'todas';

    public bool $mostrarFormulario = false;
    public ?int $editandoId = null;
    public string $mascota_nombre = '';
    public string $fecha = '';
    public string $hora = '09:30';
    public string $motivo = '';
    public string $veterinario = '';
    public string $estado = 'Pendiente';
    public string $mensaje = '';

    public function mount(): void
    {
        $this->fecha = now()->toDateString();
    }

    public function rendering($view): void
    {
        $view->layout('layouts.app-followpaws', ['title' => 'Follow Paws | Citas']);
    }

    public function getMascotasDisponiblesProperty(): Collection
    {
        return Cita::query()
            ->select('mascota_nombre')
            ->distinct()
            ->orderBy('mascota_nombre')
            ->pluck('mascota_nombre');
    }

    public function getCitasProperty(): Collection
    {
        $hoy = now()->toDateString();

        return Cita::query()
            ->when($this->filtroMascota !== '', fn ($q) => $q->where('mascota_nombre', $this->filtroMascota))
            ->when($this->filtroPeriodo === 'proximas', fn ($q) => $q->where('fecha', '>=', $hoy))
            ->when($this->filtroPeriodo === 'pasadas', fn ($q) => $q->where('fecha', '<', $hoy))
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();
    }

    public function abrirCrear(): void
    {
        $this->limpiarFormulario();
        $this->mostrarFormulario = true;
        $this->mensaje = '';
    }

    public function guardar(): void
    {
        $datos = $this->validate([
            'mascota_nombre' => ['required', 'string', 'max:100'],
            'fecha'          => ['required', 'date'],
            'hora'           => ['required', 'string', 'max:10'],
            'motivo'         => ['required', 'string', 'max:180'],
            'veterinario'    => ['required', 'string', 'max:120'],
            'estado'         => ['required', 'in:Confirmada,Pendiente,Completada,Cancelada'],
        ]);

        if ($this->editandoId) {
            Cita::findOrFail($this->editandoId)->update($datos);
            $this->mensaje = 'Cita actualizada correctamente.';
        } else {
            Cita::create($datos);
            $this->mensaje = 'Cita registrada correctamente.';
        }

        $this->limpiarFormulario();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $cita = Cita::findOrFail($id);
        $this->editandoId = $cita->id;
        $this->mascota_nombre = $cita->mascota_nombre;
        $this->fecha = $cita->fecha;
        $this->hora = $cita->hora;
        $this->motivo = $cita->motivo;
        $this->veterinario = $cita->veterinario;
        $this->estado = $cita->estado;
        $this->mostrarFormulario = true;
        $this->mensaje = '';
    }

    public function eliminar(int $id): void
    {
        Cita::findOrFail($id)->delete();
        if ($this->editandoId === $id) {
            $this->limpiarFormulario();
            $this->mostrarFormulario = false;
        }
        $this->mensaje = 'Cita eliminada correctamente.';
    }

    public function cancelarFormulario(): void
    {
        $this->limpiarFormulario();
        $this->mostrarFormulario = false;
    }

    private function limpiarFormulario(): void
    {
        $this->editandoId = null;
        $this->mascota_nombre = '';
        $this->fecha = now()->toDateString();
        $this->hora = '09:30';
        $this->motivo = '';
        $this->veterinario = '';
        $this->estado = 'Pendiente';
    }
}; ?>

<div>
  <a class="saltar" href="#contenido">Saltar al contenido</a>
  <div class="dashboard-layout">
    <aside class="sidebar">
      <a class="marca marca-logo sidebar-logo" href="{{ route('dashboard') }}" aria-label="Follow Paws - Panel">
        <img src="{{ asset('img/logo-followpaws-claro.svg') }}" alt="Follow Paws">
      </a>
      <nav aria-label="Menú del panel">
        <ul>
          <li><a href="{{ route('dashboard') }}"><img src="{{ asset('img/ico-panel-claro.svg') }}" alt="">Dashboard</a></li>
          <li><a class="activo" aria-current="page" href="{{ route('citas') }}"><img src="{{ asset('img/ico-cita-claro.svg') }}" alt="">Citas</a></li>
          <li><a href="{{ route('dashboard') }}#vacunas"><img src="{{ asset('img/ico-vacuna-claro.svg') }}" alt="">Vacunas</a></li>
          <li><a href="{{ route('dashboard') }}#historial"><img src="{{ asset('img/ico-historial-claro.svg') }}" alt="">Historial clínico</a></li>
          <li><a href="{{ route('pets') }}"><img src="{{ asset('img/ico-mascota-claro.svg') }}" alt="">Mascotas</a></li>
          <li><a href="{{ route('dashboard') }}#nuevo-registro"><img src="{{ asset('img/ico-registro-claro.svg') }}" alt="">Nuevo registro</a></li>
        </ul>
      </nav>
      <div class="sidebar-footer">
        <span class="avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name ?? 'LG', 0, 2)) }}</span>
        <div>
          <strong>{{ auth()->user()->name ?? 'Laura Gómez' }}</strong>
          <small>Tutor/a</small>
        </div>
      </div>
    </aside>

    <div class="dashboard-contenido">
      <header class="dashboard-header">
        <div><strong>Follow Paws</strong><span class="texto-suave">Citas veterinarias</span></div>
        <div style="display: flex; align-items: center; gap: 12px;">
          <span id="saludoUsuario">Hola, {{ explode(' ', auth()->user()->name ?? 'tutor')[0] }}</span>
          <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button id="cerrarSesion" class="boton boton-pequeno boton-secundario" type="submit">Cerrar sesión</button>
          </form>
        </div>
      </header>

      <main id="contenido" class="dashboard-main">
        <section class="cabecera-pagina">
          <div class="titulo-con-accion">
            <div>
              <h1>Citas veterinarias</h1>
              <p>Consulta las citas de tus mascotas y filtra por mascota o por fecha.</p>
            </div>
            <button type="button" wire:click="abrirCrear" class="boton">
              <img src="{{ asset('img/ico-cita-blanco.svg') }}" alt="">Nueva cita
            </button>
          </div>
        </section>

        @if ($mensaje)
          <div class="seccion-interna panel-blanco" role="status" style="margin-bottom: 16px; border-left: 4px solid #16a34a;">
            <p style="margin: 0; font-weight: 600;">{{ $mensaje }}</p>
          </div>
        @endif

        @if ($mostrarFormulario)
          <section class="seccion-interna panel-blanco" aria-label="Formulario de cita" style="margin-bottom: 20px;">
            <div class="titulo-con-accion" style="margin-bottom: 12px;">
              <h2 style="margin: 0;">{{ $editandoId ? 'Editar cita' : 'Agendar nueva cita' }}</h2>
              <button type="button" wire:click="cancelarFormulario" class="boton boton-pequeno boton-secundario">Cerrar</button>
            </div>

            <form wire:submit="guardar" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px;">
              <div class="campo">
                <label for="mascota_nombre">Mascota</label>
                <input id="mascota_nombre" type="text" wire:model="mascota_nombre" placeholder="Ej. Max" required>
                @error('mascota_nombre') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="fecha">Fecha</label>
                <input id="fecha" type="date" wire:model="fecha" required>
                @error('fecha') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="hora">Hora</label>
                <input id="hora" type="time" wire:model="hora" required>
                @error('hora') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="motivo">Motivo</label>
                <input id="motivo" type="text" wire:model="motivo" placeholder="Ej. Control general" required>
                @error('motivo') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="veterinario">Veterinario</label>
                <input id="veterinario" type="text" wire:model="veterinario" placeholder="Ej. Dra. Sofía Rivas" required>
                @error('veterinario') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="estado">Estado</label>
                <select id="estado" wire:model="estado">
                  <option value="Pendiente">Pendiente</option>
                  <option value="Confirmada">Confirmada</option>
                  <option value="Completada">Completada</option>
                  <option value="Cancelada">Cancelada</option>
                </select>
              </div>

              <div style="grid-column: 1 / -1; display: flex; justify-content: flex-end; gap: 10px; margin-top: 4px;">
                <button type="button" wire:click="cancelarFormulario" class="boton boton-pequeno boton-secundario">
                  Cancelar
                </button>
                <button type="submit" class="boton boton-pequeno">
                  {{ $editandoId ? 'Actualizar cita' : 'Guardar cita' }}
                </button>
              </div>
            </form>
          </section>
        @endif

        <div class="barra-filtros">
          <div class="campo">
            <label for="filtroMascota">Mascota</label>
            <select id="filtroMascota" wire:model.live="filtroMascota">
              <option value="">Todas las mascotas</option>
              @foreach ($this->mascotasDisponibles as $nombreMascota)
                <option value="{{ $nombreMascota }}">{{ $nombreMascota }}</option>
              @endforeach
            </select>
          </div>
          <div class="campo">
            <label for="filtroPeriodo">Periodo</label>
            <select id="filtroPeriodo" wire:model.live="filtroPeriodo">
              <option value="todas">Todas</option>
              <option value="proximas">Próximas</option>
              <option value="pasadas">Pasadas</option>
            </select>
          </div>
          <p class="resumen" id="resumen" role="status" aria-live="polite">
            {{ $this->citas->count() }} {{ $this->citas->count() === 1 ? 'cita' : 'citas' }}
          </p>
        </div>

        <div class="tabla-responsive">
          <table>
            <thead>
              <tr>
                <th scope="col">Fecha</th>
                <th scope="col">Hora</th>
                <th scope="col">Mascota</th>
                <th scope="col">Motivo</th>
                <th scope="col">Veterinario</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
              </tr>
            </thead>
            <tbody id="tablaCitas">
              @php
                $clasesEstado = [
                    'Confirmada' => 'ok',
                    'Pendiente'  => 'aviso',
                    'Completada' => 'neutro',
                    'Cancelada'  => 'peligro',
                ];
              @endphp

              @forelse ($this->citas as $cita)
                <tr wire:key="cita-{{ $cita->id }}">
                  <td>{{ \Carbon\Carbon::parse($cita->fecha)->locale('es')->translatedFormat('j \d\e M \d\e Y') }}</td>
                  <td>{{ $cita->hora }}</td>
                  <td><strong>{{ $cita->mascota_nombre }}</strong></td>
                  <td class="ancho">{{ $cita->motivo }}</td>
                  <td>{{ $cita->veterinario }}</td>
                  <td>
                    <span class="insignia {{ $clasesEstado[$cita->estado] ?? 'neutro' }}">
                      {{ $cita->estado }}
                    </span>
                  </td>
                  <td>
                    <div style="display: flex; gap: 6px;">
                      <button type="button" wire:click="editar({{ $cita->id }})" class="boton boton-pequeno boton-secundario">
                        Editar
                      </button>
                      <button type="button" wire:click="eliminar({{ $cita->id }})" wire:confirm="¿Seguro que deseas eliminar esta cita?" class="boton boton-pequeno boton-secundario" style="color: #dc2626; border-color: #fecaca;">
                        Eliminar
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td class="vacio" colspan="7">No hay citas registradas con estos filtros.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>
</div>
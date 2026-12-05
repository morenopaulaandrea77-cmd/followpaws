<?php

use App\Models\Vacuna;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;

new class extends Component {
    public string $filtroMascota = '';

    public bool $mostrarFormulario = false;
    public ?int $editandoId = null;
    public string $mascota_nombre = '';
    public string $vacuna = '';
    public string $ultima_aplicacion = '';
    public string $proxima_dosis = '';
    public string $estado = 'Al día';
    public string $mensaje = '';

    public function mount(): void
    {
        $this->ultima_aplicacion = now()->toDateString();
        $this->proxima_dosis = now()->addYear()->toDateString();
    }

    public function rendering($view): void
    {
        $view->layout('layouts.app-followpaws', ['title' => 'Follow Paws | Vacunas']);
    }

    public function getMascotasDisponiblesProperty(): Collection
    {
        return Vacuna::query()
            ->select('mascota_nombre')
            ->distinct()
            ->orderBy('mascota_nombre')
            ->pluck('mascota_nombre');
    }

    public function getVacunasProperty(): Collection
    {
        return Vacuna::query()
            ->when($this->filtroMascota !== '', fn ($q) => $q->where('mascota_nombre', $this->filtroMascota))
            ->orderBy('proxima_dosis')
            ->orderBy('mascota_nombre')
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
            'mascota_nombre'    => ['required', 'string', 'max:100'],
            'vacuna'            => ['required', 'string', 'max:150'],
            'ultima_aplicacion' => ['required', 'date'],
            'proxima_dosis'     => ['required', 'date'],
            'estado'            => ['required', 'in:Al día,Por renovar,Vencida'],
        ]);

        if ($this->editandoId) {
            Vacuna::findOrFail($this->editandoId)->update($datos);
            $this->mensaje = 'Vacuna actualizada correctamente.';
        } else {
            Vacuna::create($datos);
            $this->mensaje = 'Vacuna registrada correctamente.';
        }

        $this->limpiarFormulario();
        $this->mostrarFormulario = false;
    }

    public function editar(int $id): void
    {
        $item = Vacuna::findOrFail($id);
        $this->editandoId = $item->id;
        $this->mascota_nombre = $item->mascota_nombre;
        $this->vacuna = $item->vacuna;
        $this->ultima_aplicacion = $item->ultima_aplicacion;
        $this->proxima_dosis = $item->proxima_dosis;
        $this->estado = $item->estado;
        $this->mostrarFormulario = true;
        $this->mensaje = '';
    }

    public function eliminar(int $id): void
    {
        Vacuna::findOrFail($id)->delete();
        if ($this->editandoId === $id) {
            $this->limpiarFormulario();
            $this->mostrarFormulario = false;
        }
        $this->mensaje = 'Vacuna eliminada correctamente.';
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
        $this->vacuna = '';
        $this->ultima_aplicacion = now()->toDateString();
        $this->proxima_dosis = now()->addYear()->toDateString();
        $this->estado = 'Al día';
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
          <li><a href="{{ route('citas') }}"><img src="{{ asset('img/ico-cita-claro.svg') }}" alt="">Citas</a></li>
          <li><a class="activo" aria-current="page" href="{{ route('vacunas') }}"><img src="{{ asset('img/ico-vacuna-claro.svg') }}" alt="">Vacunas</a></li>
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
        <div><strong>Follow Paws</strong><span class="texto-suave">Esquema de vacunación</span></div>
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
              <h1>Vacunas</h1>
              <p>Revisa cuándo se aplicó cada vacuna y cuándo toca renovarla.</p>
            </div>
            <button type="button" wire:click="abrirCrear" class="boton">
              <img src="{{ asset('img/ico-vacuna-blanco.svg') }}" alt="">Nueva vacuna
            </button>
          </div>
        </section>

        @if ($mensaje)
          <div class="seccion-interna panel-blanco" role="status" style="margin-bottom: 16px; border-left: 4px solid #16a34a;">
            <p style="margin: 0; font-weight: 600;">{{ $mensaje }}</p>
          </div>
        @endif

        @if ($mostrarFormulario)
          <section class="seccion-interna panel-blanco" aria-label="Formulario de vacuna" style="margin-bottom: 20px;">
            <div class="titulo-con-accion" style="margin-bottom: 12px;">
              <h2 style="margin: 0;">{{ $editandoId ? 'Editar vacuna' : 'Registrar vacuna' }}</h2>
              <button type="button" wire:click="cancelarFormulario" class="boton boton-pequeno boton-secundario">Cerrar</button>
            </div>

            <form wire:submit="guardar" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px;">
              <div class="campo">
                <label for="mascota_nombre">Mascota</label>
                <input id="mascota_nombre" type="text" wire:model="mascota_nombre" placeholder="Ej. Max" required>
                @error('mascota_nombre') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="vacuna">Vacuna</label>
                <input id="vacuna" type="text" wire:model="vacuna" placeholder="Ej. Rabia" required>
                @error('vacuna') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="ultima_aplicacion">Última aplicación</label>
                <input id="ultima_aplicacion" type="date" wire:model="ultima_aplicacion" required>
                @error('ultima_aplicacion') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="proxima_dosis">Próxima dosis</label>
                <input id="proxima_dosis" type="date" wire:model="proxima_dosis" required>
                @error('proxima_dosis') <small style="color: #dc2626;">{{ $message }}</small> @enderror
              </div>

              <div class="campo">
                <label for="estado">Estado</label>
                <select id="estado" wire:model="estado">
                  <option value="Al día">Al día</option>
                  <option value="Por renovar">Por renovar</option>
                  <option value="Vencida">Vencida</option>
                </select>
              </div>

              <div style="grid-column: 1 / -1; display: flex; justify-content: flex-end; gap: 10px; margin-top: 4px;">
                <button type="button" wire:click="cancelarFormulario" class="boton boton-pequeno boton-secundario">
                  Cancelar
                </button>
                <button type="submit" class="boton boton-pequeno">
                  {{ $editandoId ? 'Actualizar vacuna' : 'Guardar vacuna' }}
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
          <p class="resumen" id="resumen" role="status" aria-live="polite">
            {{ $this->vacunas->count() }} {{ $this->vacunas->count() === 1 ? 'vacuna' : 'vacunas' }}
          </p>
        </div>

        <div class="tabla-responsive">
          <table>
            <thead>
              <tr>
                <th scope="col">Mascota</th>
                <th scope="col">Vacuna</th>
                <th scope="col">Última aplicación</th>
                <th scope="col">Próxima dosis</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
              </tr>
            </thead>
            <tbody id="tablaVacunas">
              @php
                $clasesEstado = [
                    'Al día'      => 'ok',
                    'Por renovar' => 'aviso',
                    'Vencida'     => 'peligro',
                ];
              @endphp

              @forelse ($this->vacunas as $item)
                <tr wire:key="vacuna-{{ $item->id }}">
                  <td><strong>{{ $item->mascota_nombre }}</strong></td>
                  <td class="ancho">{{ $item->vacuna }}</td>
                  <td>{{ \Carbon\Carbon::parse($item->ultima_aplicacion)->locale('es')->translatedFormat('j \d\e M \d\e Y') }}</td>
                  <td>{{ \Carbon\Carbon::parse($item->proxima_dosis)->locale('es')->translatedFormat('j \d\e M \d\e Y') }}</td>
                  <td>
                    <span class="insignia {{ $clasesEstado[$item->estado] ?? 'neutro' }}">
                      {{ $item->estado }}
                    </span>
                  </td>
                  <td>
                    <div style="display: flex; gap: 6px;">
                      <button type="button" wire:click="editar({{ $item->id }})" class="boton boton-pequeno boton-secundario">
                        Editar
                      </button>
                      <button type="button" wire:click="eliminar({{ $item->id }})" wire:confirm="¿Seguro que deseas eliminar esta vacuna?" class="boton boton-pequeno boton-secundario" style="color: #dc2626; border-color: #fecaca;">
                        Eliminar
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td class="vacio" colspan="6">No hay vacunas registradas con este filtro.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>
</div>
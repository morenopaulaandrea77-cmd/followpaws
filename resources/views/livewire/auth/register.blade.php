<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.followpaws-auth', ['title' => 'Follow Paws | Crear cuenta'])] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="login-card">
  <h2 id="titulo-registro">Crear cuenta</h2>
  <p class="texto-suave">Regístrate para gestionar las citas y el cuidado de tus mascotas.</p>

  <form wire:submit="register" id="formRegistro" novalidate>
    <div class="campo">
      <label for="name">Nombre completo</label>
      <input wire:model="name" id="name" name="name" type="text" autocomplete="name" placeholder="Ej. Jordan Montero" required autofocus>
      @error('name')
        <small class="error" style="display:block;">{{ $message }}</small>
      @enderror
    </div>

    <div class="campo">
      <label for="email">Correo electrónico</label>
      <input wire:model="email" id="email" name="email" type="email" autocomplete="email" placeholder="tutor@followpaws.com" required>
      @error('email')
        <small class="error" style="display:block;">{{ $message }}</small>
      @enderror
    </div>

    <div class="campo campo-clave">
      <label for="password">Contraseña</label>
      <input wire:model="password" id="password" name="password" type="password" minlength="6" autocomplete="new-password" placeholder="Mínimo 8 caracteres" required>
      <button class="ver-clave" type="button" onclick="const inp = document.getElementById('password'); const esPass = inp.type === 'password'; inp.type = esPass ? 'text' : 'password'; this.textContent = esPass ? 'Ocultar' : 'Mostrar';">Mostrar</button>
      @error('password')
        <small class="error" style="display:block;">{{ $message }}</small>
      @enderror
    </div>

    <div class="campo">
      <label for="password_confirmation">Confirmar contraseña</label>
      <input wire:model="password_confirmation" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Repite tu contraseña" required>
      @error('password_confirmation')
        <small class="error" style="display:block;">{{ $message }}</small>
      @enderror
    </div>

    <button class="boton boton-bloque" type="submit">
      <img src="{{ asset('img/ico-patita-blanco.svg') }}" alt="">
      Crear cuenta
    </button>
  </form>

  <div style="text-align: center; margin-top: 16px;">
    <p class="texto-suave">
      ¿Ya tienes una cuenta?
      <a href="{{ route('login') }}" style="font-weight: 700; text-decoration: underline;">Inicia sesión aquí</a>
    </p>
  </div>

  <a class="enlace-centro" href="{{ route('home') }}">Volver al inicio</a>
</div>
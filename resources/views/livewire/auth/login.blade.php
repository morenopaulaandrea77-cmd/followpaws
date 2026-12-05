<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.followpaws-auth', ['title' => 'Follow Paws | Iniciar sesión'])] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="login-card">
  <h2 id="titulo-login">Iniciar sesión</h2>
  <p class="texto-suave">Ingresa tu correo y contraseña para acceder a tu panel.</p>

  <form wire:submit="login" id="formLogin" novalidate>
    <div class="campo">
      <label for="email">Correo electrónico</label>
      <input wire:model="email" id="email" name="email" type="email" autocomplete="username" placeholder="tutor@followpaws.com" required autofocus>
      @error('email')
        <small class="error" style="display:block;">{{ $message }}</small>
      @enderror
    </div>

    <div class="campo campo-clave">
      <label for="password">Contraseña</label>
      <input wire:model="password" id="password" name="password" type="password" minlength="6" autocomplete="current-password" placeholder="Mínimo 6 caracteres" required>
      <button class="ver-clave" type="button" onclick="const inp = document.getElementById('password'); const esPass = inp.type === 'password'; inp.type = esPass ? 'text' : 'password'; this.textContent = esPass ? 'Ocultar' : 'Mostrar';">Mostrar</button>
      @error('password')
        <small class="error" style="display:block;">{{ $message }}</small>
      @enderror
    </div>

    <button class="boton boton-bloque" type="submit">
      <img src="{{ asset('img/ico-patita-blanco.svg') }}" alt="">
      Ingresar
    </button>
  </form>

  <div style="text-align: center; margin-top: 16px;">
    <p class="texto-suave">
      ¿No tienes cuenta?
      <a href="{{ route('register') }}" style="font-weight: 700; text-decoration: underline;">Regístrate aquí</a>
    </p>
  </div>

  <aside class="credenciales">
    <strong>Credenciales de práctica</strong>
    <p>Correo: tutor@followpaws.com<br>Contraseña: paws2026</p>
  </aside>

  <a class="enlace-centro" href="{{ route('home') }}">Volver al inicio</a>
</div>
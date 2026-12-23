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

new #[Layout('components.layouts.auth')]
    class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $defaultRoute = Auth::user()->isAdmin() ? 'admin.dashboard' : 'dashboard';

        $this->redirectIntended(default: route($defaultRoute, absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email) . '|' . request()->ip());
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="q-auth-heading space-y-2">
        <p class="q-auth-eyebrow">AKUN QUENCHLESS</p>
        <h2>Selamat datang kembali</h2>
        <p>Masuk untuk melanjutkan ke akun Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="q-auth-status" :status="session('status')" />

    <form wire:submit="login" class="q-auth-form flex flex-col gap-5">
        <!-- Email Address -->
        <flux:input wire:model="email" label="Alamat email" type="email" name="email" required autofocus
            autocomplete="email" placeholder="nama@email.com" />

        <!-- Password -->
        <div class="relative" x-data="{ visible: false }">
            <flux:input wire:model="password" label="Kata sandi" type="password" name="password" required
                autocomplete="current-password" placeholder="Masukkan kata sandi" class="pr-12"
                x-bind:type="visible ? 'text' : 'password'" />

            <button type="button" x-on:click="visible = !visible"
                x-bind:aria-label="visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                x-bind:title="visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                class="absolute right-2 bottom-1.5 inline-flex size-9 items-center justify-center rounded-md text-neutral-500 transition hover:bg-white/5 hover:text-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-500">
                <flux:icon name="eye" x-show="!visible" class="size-5" />
                <flux:icon name="eye-slash" x-show="visible" class="size-5" />
            </button>

            @if (Route::has('password.request'))
                <x-text-link class="q-auth-link absolute right-0 top-0" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </x-text-link>
            @endif
        </div>

        <!-- Remember Me -->
        <flux:checkbox wire:model="remember" label="Ingat saya" />

        <div class="flex items-center justify-end">
            <flux:button variant="primary" type="submit" class="q-auth-submit w-full">Masuk ke akun</flux:button>
        </div>
    </form>

    <div class="q-auth-register space-x-1 text-sm">
        Belum punya akun?
        <x-text-link class="q-auth-link" href="{{ route('register') }}">Buat akun</x-text-link>
    </div>
</div>
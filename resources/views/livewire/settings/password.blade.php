<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Ubah kata sandi" subheading="Gunakan kata sandi yang panjang dan kuat agar akun admin tetap aman.">
        <form wire:submit="updatePassword" class="space-y-5">
            <div>
                <label for="update_password_current_password" class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Kata sandi saat ini</label>
                <input id="update_password_current_password" wire:model="current_password" type="password" name="current_password" required autocomplete="current-password"
                    class="q-admin-input">
                @error('current_password')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="update_password_password" class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Kata sandi baru</label>
                <input id="update_password_password" wire:model="password" type="password" name="password" required autocomplete="new-password"
                    class="q-admin-input">
                @error('password')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="update_password_password_confirmation" class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Konfirmasi kata sandi baru</label>
                <input id="update_password_password_confirmation" wire:model="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="q-admin-input">
                @error('password_confirmation')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 border-t border-white/[0.08] pt-5">
                <button type="submit" class="q-admin-btn-gold min-h-10 rounded-lg px-5 text-sm font-semibold">
                    Simpan
                </button>

                <x-action-message class="text-xs font-medium text-emerald-300" on="password-updated">
                    Tersimpan.
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>

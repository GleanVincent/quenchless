<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Profil" subheading="Perbarui nama dan alamat email akun admin.">
        <form wire:submit="updateProfileInformation" class="space-y-5">
            <div>
                <label for="settings-name" class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Nama</label>
                <input id="settings-name" wire:model="name" type="text" name="name" required autofocus autocomplete="name"
                    class="q-admin-input">
                @error('name')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="settings-email" class="mb-1.5 block text-xs font-semibold tracking-wide text-[#DFBA78]">Email</label>
                <input id="settings-email" wire:model="email" type="email" name="email" required autocomplete="email"
                    class="q-admin-input">
                @error('email')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 border-t border-white/[0.08] pt-5">
                <button type="submit" class="q-admin-btn-gold min-h-10 rounded-lg px-5 text-sm font-semibold">
                    Simpan
                </button>

                <x-action-message class="text-xs font-medium text-emerald-300" on="profile-updated">
                    Tersimpan.
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>

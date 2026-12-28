<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    Volt::route('login', 'auth.login')
        ->name('login');

    Route::get('register', fn () => to_route('login')
        ->with('status', 'Pendaftaran akun hanya dapat dilakukan oleh admin.'));
});

Route::post('logout', Logout::class)
    ->name('logout');

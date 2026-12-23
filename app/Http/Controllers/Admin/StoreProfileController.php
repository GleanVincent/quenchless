<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreProfileController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'storeProfile' => StoreProfile::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:2000'],
            'whatsapp_number' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9][0-9\s().-]{7,23}$/'],
        ]);

        $profile = StoreProfile::query()->first() ?? new StoreProfile;
        $profile->fill($data)->save();

        return to_route('admin.dashboard')->with('status', 'Profil toko berhasil diperbarui.');
    }
}
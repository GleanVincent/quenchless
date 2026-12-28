<?php

namespace Tests\Feature;

use App\Data\ProductCatalog;
use App\Models\StoreProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStoreProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_store_description_and_whatsapp_number(): void
    {
        $this->actingAs($this->admin())
            ->patch(route('admin.store-profile.update'), [
                'description' => 'Showroom instrumen pilihan di Palembang.',
                'whatsapp_number' => '+62 812-3456-7890',
                'address' => 'Jl. Sudirman No. 10, Palembang',
                'hours' => 'Senin – Sabtu, 09.00 – 21.00 WIB',
                'email' => 'kontak@quenchlessmusic.id',
                'instagram_url' => 'https://www.instagram.com/quenchless_test/',
                'facebook_url' => 'https://www.facebook.com/quenchless_test/',
                'maps_url' => 'https://maps.google.com/?q=Quenchless+Test',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('store_profiles', [
            'description' => 'Showroom instrumen pilihan di Palembang.',
            'whatsapp_number' => '+62 812-3456-7890',
            'address' => 'Jl. Sudirman No. 10, Palembang',
            'hours' => 'Senin – Sabtu, 09.00 – 21.00 WIB',
            'email' => 'kontak@quenchlessmusic.id',
            'instagram_url' => 'https://www.instagram.com/quenchless_test/',
            'facebook_url' => 'https://www.facebook.com/quenchless_test/',
            'maps_url' => 'https://maps.google.com/?q=Quenchless+Test',
        ]);
    }

    public function test_customers_cannot_update_store_profile(): void
    {
        $this->actingAs(User::factory()->create())
            ->patch(route('admin.store-profile.update'), [
                'description' => 'Unauthorized edit',
                'whatsapp_number' => '6281234567890',
            ])
            ->assertForbidden();
    }

    public function test_public_homepage_and_whatsapp_link_use_saved_store_profile(): void
    {
        StoreProfile::query()->create([
            'description' => 'Showroom instrumen pilihan di Palembang.',
            'whatsapp_number' => '+62 812-3456-7890',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Showroom instrumen pilihan di Palembang.');

        $this->assertStringStartsWith('https://wa.me/6281234567890', ProductCatalog::whatsappUrl());
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => User::ROLE_ADMIN])->save();

        return $user->fresh();
    }
}
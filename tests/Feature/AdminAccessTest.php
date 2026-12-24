<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_the_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_customers_cannot_access_the_admin_dashboard(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Sesi akun non-admin telah diakhiri. Silakan masuk dengan akun admin.');

        $this->assertGuest();
    }

    public function test_customers_cannot_access_the_user_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admins_can_access_the_admin_dashboard(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Profil toko')
            ->assertDontSee('Beranda toko')
            ->assertDontSee('Katalog publik');
    }

    public function test_admins_see_management_links_on_the_public_storefront(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Kelola toko')
            ->assertSee('Kelola produk')
            ->assertSee('Profil toko');
    }

    public function test_customers_do_not_see_admin_management_links_on_the_storefront(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('Kelola toko')
            ->assertDontSee('Kelola produk');
    }

    public function test_admins_are_redirected_to_the_storefront_after_login(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        Volt::test('auth.login')
            ->set('email', $admin->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('home', absolute: false));
    }

    public function test_new_users_default_to_the_customer_role(): void
    {
        $user = User::factory()->create();

        $this->assertSame(User::ROLE_CUSTOMER, $user->fresh()->role);
    }
}

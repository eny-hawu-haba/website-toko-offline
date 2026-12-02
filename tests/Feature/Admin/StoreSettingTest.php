<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StoreSettingTest extends TestCase
{
    use RefreshDatabase;

    public static function nonAdminRoles(): array
    {
        return [
            'customer' => ['customer'],
            'cashier' => ['cashier'],
        ];
    }

    #[DataProvider('nonAdminRoles')]
    public function test_non_admin_cannot_update_website_settings(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)
            ->put(route('admin.settings.update'), ['store_name' => 'Unauthorized'])
            ->assertForbidden();

        $this->assertDatabaseHas('store_settings', [
            'id' => 1,
            'store_name' => 'STYLES SQUAD',
        ]);
    }

    public function test_guest_is_redirected_from_website_settings(): void
    {
        $this->get(route('admin.settings.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_update_website_settings_and_homepage_displays_them_safely(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $settings = $this->validSettings();
        $settings['store_name'] = 'Styles Squad Baru';
        $settings['hero_description'] = '<strong>Halo pengunjung</strong>';

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Website')
            ->assertSee('Dashboard Admin')
            ->assertSee('Selamat datang, '.$admin->name.'.');

        $this->put(route('admin.settings.update'), $settings)
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('success', 'Pengaturan website berhasil disimpan.');

        $this->assertDatabaseHas('store_settings', [
            'id' => 1,
            'store_name' => 'Styles Squad Baru',
            'email' => 'halo@stylessquad.com',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Styles Squad Baru')
            ->assertSee('&lt;strong&gt;Halo pengunjung&lt;/strong&gt;', false)
            ->assertDontSee('<strong>Halo pengunjung</strong>', false)
            ->assertSee('Pengaturan Website');

        $this->get(route('promo'))
            ->assertOk()
            ->assertSee('Upgrade gayamu.')
            ->assertSee('Koleksi fashion untukmu.')
            ->assertDontSee('Tentang Kami')
            ->assertDontSee('Kontak Kami');
    }

    public function test_customer_does_not_see_admin_settings_link(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('Pengaturan Website');
    }

    public function test_invalid_email_is_rejected_without_changing_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $settings = $this->validSettings();
        $settings['email'] = 'not-an-email';

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), $settings)
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors([
                'email' => 'The email field must be a valid email address.',
            ]);

        $this->assertDatabaseHas('store_settings', [
            'id' => 1,
            'email' => 'stylessquad.store@gmail.com',
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function validSettings(): array
    {
        return [
            'store_name' => 'STYLES SQUAD',
            'tagline' => 'Gaya Kamu, Cerita Kamu.',
            'email' => 'halo@stylessquad.com',
            'phone' => '081234567890',
            'address' => 'Sabu Raijua, Nusa Tenggara Timur.',
            'operating_hours' => 'Senin - Sabtu, 09.00 - 21.00 WITA',
            'hero_eyebrow' => 'WELCOME TO STYLES SQUAD',
            'hero_title' => 'TEMUKAN GAYA',
            'hero_highlight' => 'FAVORITMU',
            'hero_description' => 'Temukan fashion favoritmu.',
            'promo_title' => 'Upgrade gayamu.',
            'promo_description' => 'Koleksi fashion untukmu.',
        ];
    }
}

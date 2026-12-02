<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_scheduled_product_promo(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::create([
            'nama' => 'Jaket Squad',
            'kategori' => 'Jaket',
            'harga' => 100000,
            'stok' => 5,
        ]);
        $startsAt = now()->subDay()->format('Y-m-d\TH:i');
        $endsAt = now()->addDay()->format('Y-m-d\TH:i');

        $this->actingAs($admin)
            ->get(route('admin.promos.index'))
            ->assertOk()
            ->assertSee('Kelola Promo')
            ->assertSee(route('admin.promos.create'), false);

        $this->get(route('admin.promos.create'))
            ->assertOk()
            ->assertSee('Nama Promo')
            ->assertSee('Persentase Diskon (%)')
            ->assertSee('Tanggal &amp; Waktu Mulai', false)
            ->assertSee('Tanggal &amp; Waktu Berakhir', false);

        $this->post(route('admin.promos.store'), [
            'product_id' => $product->id,
            'nama' => 'Promo Akhir Tahun',
            'persentase_diskon' => 20,
            'mulai_pada' => $startsAt,
            'berakhir_pada' => $endsAt,
            'status' => 'active',
        ])->assertRedirect(route('admin.promos.index'));

        $promo = Promo::where('product_id', $product->id)->firstOrFail();
        $this->assertSame('Promo Akhir Tahun', $promo->nama);
        $this->assertSame(20, (int) $promo->persentase_diskon);
        $this->assertSame('active', $promo->status);

        $this->get(route('admin.promos.index'))
            ->assertOk()
            ->assertSee('Promo Akhir Tahun')
            ->assertSee('Rp80.000')
            ->assertSee('Aktif');

        $this->get(route('admin.promos.edit', $promo))
            ->assertOk()
            ->assertSee('Edit Promo')
            ->assertSee('Promo Akhir Tahun');

        $this->put(route('admin.promos.update', $promo), [
            'product_id' => $product->id,
            'nama' => 'Promo Revisi',
            'persentase_diskon' => 30,
            'mulai_pada' => $startsAt,
            'berakhir_pada' => $endsAt,
            'status' => 'inactive',
        ])->assertRedirect(route('admin.promos.index'));

        $this->assertDatabaseHas('promos', [
            'id' => $promo->id,
            'nama' => 'Promo Revisi',
            'persentase_diskon' => 30,
            'status' => 'inactive',
        ]);

        $this->delete(route('admin.promos.destroy', $promo))
            ->assertRedirect(route('admin.promos.index'));

        $this->assertDatabaseMissing('promos', ['id' => $promo->id]);
    }

    public function test_guests_are_redirected_from_promo_management(): void
    {
        $this->get(route('admin.promos.index'))
            ->assertRedirect(route('login'));
    }

    public function test_customers_cannot_manage_promos(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.promos.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_create_a_second_promo_for_the_same_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::create([
            'nama' => 'Kaos Promo',
            'kategori' => 'Kaos',
            'harga' => 80000,
            'stok' => 4,
        ]);
        Promo::create([
            'product_id' => $product->id,
            'nama' => 'Promo Pertama',
            'persentase_diskon' => 10,
            'mulai_pada' => now()->subDay(),
            'berakhir_pada' => now()->addDay(),
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.promos.store'), [
                'product_id' => $product->id,
                'nama' => 'Promo Kedua',
                'persentase_diskon' => 15,
                'mulai_pada' => now()->subDay()->format('Y-m-d\TH:i'),
                'berakhir_pada' => now()->addDay()->format('Y-m-d\TH:i'),
                'status' => 'active',
            ])
            ->assertSessionHasErrors('product_id');

        $this->assertDatabaseCount('promos', 1);
    }

    public function test_admin_must_choose_a_valid_discount_and_date_range(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::create([
            'nama' => 'Kaos Diskon',
            'kategori' => 'Kaos',
            'harga' => 80000,
            'stok' => 4,
        ]);
        $startsAt = now()->addDay()->format('Y-m-d\TH:i');
        $endsAt = now()->subDay()->format('Y-m-d\TH:i');

        $this->actingAs($admin)
            ->post(route('admin.promos.store'), [
                'product_id' => $product->id,
                'nama' => 'Promo Tidak Valid',
                'persentase_diskon' => 101,
                'mulai_pada' => $startsAt,
                'berakhir_pada' => $endsAt,
                'status' => 'active',
            ])
            ->assertSessionHasErrors(['persentase_diskon', 'berakhir_pada']);

        $this->assertDatabaseCount('promos', 0);
    }
}

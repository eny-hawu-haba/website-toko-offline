<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoDiscountTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_promo_is_shown_and_discounted_price_is_charged_at_checkout(): void
    {
        $product = Product::create([
            'nama' => 'Hoodie Promo',
            'kategori' => 'Pakaian',
            'harga' => 100000,
            'stok' => 5,
        ]);
        Promo::create([
            'product_id' => $product->id,
            'nama' => 'Promo Aktif',
            'persentase_diskon' => 25,
            'mulai_pada' => now()->subDay(),
            'berakhir_pada' => now()->addDay(),
            'status' => 'active',
        ]);

        $futureProduct = Product::create([
            'nama' => 'Produk Terjadwal',
            'kategori' => 'Pakaian',
            'harga' => 100000,
            'stok' => 5,
        ]);
        Promo::create([
            'product_id' => $futureProduct->id,
            'nama' => 'Promo Mendatang',
            'persentase_diskon' => 50,
            'mulai_pada' => now()->addDay(),
            'berakhir_pada' => now()->addDays(2),
            'status' => 'active',
        ]);

        $expiredProduct = Product::create([
            'nama' => 'Produk Kedaluwarsa',
            'kategori' => 'Pakaian',
            'harga' => 100000,
            'stok' => 5,
        ]);
        Promo::create([
            'product_id' => $expiredProduct->id,
            'nama' => 'Promo Berakhir',
            'persentase_diskon' => 50,
            'mulai_pada' => now()->subDays(2),
            'berakhir_pada' => now()->subDay(),
            'status' => 'active',
        ]);

        $inactiveProduct = Product::create([
            'nama' => 'Produk Tanpa Promo',
            'kategori' => 'Pakaian',
            'harga' => 100000,
            'stok' => 5,
        ]);
        Promo::create([
            'product_id' => $inactiveProduct->id,
            'nama' => 'Promo Nonaktif',
            'persentase_diskon' => 50,
            'mulai_pada' => now()->subDay(),
            'berakhir_pada' => now()->addDay(),
            'status' => 'inactive',
        ]);

        $this->get(route('promo'))
            ->assertOk()
            ->assertSee('Promo Aktif')
            ->assertSee('Hoodie Promo')
            ->assertSee('Rp75.000')
            ->assertSee('Promo Mendatang')
            ->assertSee('Produk Terjadwal')
            ->assertSee('Terjadwal')
            ->assertSee('Rp50.000')
            ->assertDontSee('Promo Berakhir')
            ->assertDontSee('Promo Nonaktif');

        $this->get(route('produk'))
            ->assertOk()
            ->assertSee('Promo Aktif')
            ->assertSee('Produk Terjadwal')
            ->assertSee('Produk Kedaluwarsa')
            ->assertSee('Produk Tanpa Promo')
            ->assertDontSee('Promo Mendatang')
            ->assertDontSee('Promo Berakhir')
            ->assertDontSee('Promo Nonaktif');

        $cart = [
            $product->id.'-m' => [
                'product_id' => $product->id,
                'jumlah' => 2,
                'ukuran' => 'M',
            ],
        ];

        $this->withSession(['cart' => $cart])
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Rp100.000')
            ->assertSee('Rp75.000')
            ->assertSee('Promo Aktif');

        $this->withSession(['cart' => $cart])
            ->post(route('checkout.proses'), [
                'nama' => 'Pembeli Promo',
                'telepon' => '08123456789',
                'alamat' => 'Jakarta',
                'metode_pembayaran' => 'COD',
            ])
            ->assertRedirect(route('struk'));

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(150000.0, (float) $order->total);
        $this->assertSame(75000.0, (float) $order->items->first()->price);
    }
}

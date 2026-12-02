<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierSaleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_search_products_and_manage_a_size_specific_cart(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $product = Product::create([
            'kode_produk' => 'SS-KSR-001',
            'nama' => 'Kaos Harian',
            'kategori' => 'Pakaian',
            'ukuran' => 'M, L',
            'harga' => 85000,
            'stok' => 4,
        ]);
        Product::create([
            'kode_produk' => 'SS-KSR-002',
            'nama' => 'Kaos Lain',
            'kategori' => 'Pakaian',
            'harga' => 70000,
            'stok' => 2,
        ]);
        $inactiveProduct = Product::create([
            'nama' => 'Kaos Tidak Aktif',
            'kategori' => 'Pakaian',
            'harga' => 70000,
            'stok' => 3,
            'status' => 'inactive',
        ]);
        Product::create([
            'nama' => 'Kaos Habis',
            'kategori' => 'Pakaian',
            'harga' => 70000,
            'stok' => 0,
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.sales.create', ['cari' => 'SS-KSR-001']))
            ->assertOk()
            ->assertSee('Kaos Harian')
            ->assertSee('SS-KSR-001')
            ->assertDontSee('Kaos Tidak Aktif')
            ->assertDontSee('Kaos Habis')
            ->assertSee('Scan kode barang')
            ->assertSee('Cari berdasarkan nama')
            ->assertSee('Konfirmasi Pembayaran')
            ->assertSee('Periksa Lagi')
            ->assertSee('Konfirmasi &amp; Bayar', false)
            ->assertSee('value="M"', false);

        $this->get(route('kasir.sales.create', ['kode' => 'SS-KSR-001']))
            ->assertOk()
            ->assertSee('Kaos Harian')
            ->assertDontSee('Kaos Lain');

        $this->get(route('kasir.sales.create', ['cari' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertDontSee('Kaos Harian');

        $this->post(route('kasir.cart.store'), [
            'product_id' => $inactiveProduct->id,
            'ukuran' => 'M',
            'jumlah' => 1,
        ])->assertSessionHasErrors('product_id');

        $this->post(route('kasir.cart.store'), [
            'product_id' => $product->id,
            'ukuran' => 'XL',
            'jumlah' => 1,
        ])->assertSessionHasErrors('ukuran');

        $this->post(route('kasir.cart.store'), [
            'product_id' => $product->id,
            'ukuran' => 'M',
            'jumlah' => 2,
        ])->assertRedirect(route('kasir.sales.create'));

        $this->get(route('kasir.sales.create'))
            ->assertOk()
            ->assertSee('Kaos Harian')
            ->assertSee('Total belanja')
            ->assertSee('Rp170.000');

        $this->patch(route('kasir.cart.update'), [
            'product_id' => $product->id,
            'ukuran' => 'M',
            'jumlah' => 3,
        ])->assertRedirect(route('kasir.sales.create'));

        $this->get(route('kasir.sales.create'))
            ->assertOk()
            ->assertSee('Rp255.000');

        $this->delete(route('kasir.cart.destroy'), [
            'product_id' => $product->id,
            'ukuran' => 'M',
        ])->assertRedirect(route('kasir.sales.create'));

        $this->assertSame([], session('cashier_cart'));
    }

    public function test_cashier_sale_records_cash_change_and_updates_inventory(): void
    {
        $cashier = User::factory()->create([
            'name' => 'Sari Kasir',
            'role' => 'cashier',
        ]);
        $product = Product::create([
            'nama' => 'Jaket Kasir',
            'kategori' => 'Jaket',
            'ukuran' => 'M, L',
            'harga' => 85000,
            'stok' => 5,
        ]);

        $this->actingAs($cashier)
            ->post(route('kasir.cart.store'), [
                'product_id' => $product->id,
                'ukuran' => 'L',
                'jumlah' => 2,
            ])
            ->assertRedirect(route('kasir.sales.create'));

        $response = $this->post(route('kasir.sales.store'), [
            'nama_pelanggan' => '<script>alert(1)</script>',
            'cash_received' => 200000,
        ]);

        $order = Order::with('items')->firstOrFail();

        $response->assertRedirect(route('kasir.sales.receipt', $order));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'cashier_id' => $cashier->id,
            'sales_channel' => 'in_store',
            'payment_method' => 'Tunai',
            'payment_status' => 'paid',
            'status' => 'completed',
            'total' => 170000,
            'cash_received' => 200000,
            'change_given' => 30000,
            'customer_name' => '<script>alert(1)</script>',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Jaket Kasir',
            'size' => 'L',
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 3,
        ]);
        $this->assertFalse(session()->has('cashier_cart'));

        $this->get(route('kasir.sales.receipt', $order))
            ->assertOk()
            ->assertSee('STRUK PEMBAYARAN')
            ->assertSee('Uang diterima')
            ->assertSee('Rp200.000')
            ->assertSee('Kembalian')
            ->assertSee('Rp30.000')
            ->assertSee('Sari Kasir')
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);

        $this->get(route('kasir.sales.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Lihat / Cetak Struk');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Transaksi Kasir')
            ->assertSee($order->order_number);
    }

    public function test_cashier_cannot_complete_a_sale_when_cash_is_less_than_total(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $product = Product::create([
            'nama' => 'Celana Kasir',
            'kategori' => 'Pakaian',
            'harga' => 90000,
            'stok' => 3,
        ]);

        $this->actingAs($cashier)
            ->post(route('kasir.cart.store'), [
                'product_id' => $product->id,
                'ukuran' => 'M',
                'jumlah' => 2,
            ]);

        $this->post(route('kasir.sales.store'), [
            'cash_received' => 100000,
        ])
            ->assertSessionHasErrors([
                'cash_received' => 'Uang tunai yang diterima kurang dari total transaksi.',
            ]);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 3,
        ]);
        $this->assertNotEmpty(session('cashier_cart'));
    }

    public function test_cashier_sale_rechecks_stock_before_recording_the_order(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $product = Product::create([
            'nama' => 'Topi Kasir',
            'kategori' => 'Aksesori',
            'harga' => 50000,
            'stok' => 2,
        ]);

        $this->actingAs($cashier)
            ->post(route('kasir.cart.store'), [
                'product_id' => $product->id,
                'ukuran' => 'S',
                'jumlah' => 2,
            ]);
        $product->update(['stok' => 1]);

        $this->post(route('kasir.sales.store'), [
            'cash_received' => 100000,
        ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 1,
        ]);
        $this->assertNotEmpty(session('cashier_cart'));
    }

    public function test_cashier_sale_rejects_products_deactivated_after_they_were_added(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $product = Product::create([
            'nama' => 'Tas Kasir',
            'kategori' => 'Aksesori',
            'harga' => 65000,
            'stok' => 2,
        ]);

        $this->actingAs($cashier)
            ->post(route('kasir.cart.store'), [
                'product_id' => $product->id,
                'ukuran' => 'S',
                'jumlah' => 1,
            ]);
        $product->update(['status' => 'inactive']);

        $this->post(route('kasir.sales.store'), [
            'cash_received' => 65000,
        ])->assertSessionHasErrors([
            'cart' => 'Ada produk yang sudah tidak tersedia. Periksa kembali keranjang.',
        ]);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 2,
            'status' => 'inactive',
        ]);
    }

    public function test_cashier_receipts_are_not_visible_to_another_cashier(): void
    {
        $owner = User::factory()->create(['role' => 'cashier']);
        $anotherCashier = User::factory()->create(['role' => 'cashier']);
        $order = Order::create([
            'cashier_id' => $owner->id,
            'sales_channel' => 'in_store',
            'order_number' => 'SS-KSR-RECEIPT-001',
            'customer_name' => 'Pelanggan',
            'payment_method' => 'Tunai',
            'payment_status' => 'paid',
            'status' => 'completed',
            'total' => 50000,
            'cash_received' => 50000,
            'change_given' => 0,
        ]);

        $this->actingAs($owner)
            ->get(route('kasir.sales.index'))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($anotherCashier)
            ->get(route('kasir.sales.receipt', $order))
            ->assertNotFound();

        $this->get(route('kasir.sales.index'))
            ->assertOk()
            ->assertDontSee($order->order_number);
    }

    public function test_non_cashier_cannot_open_the_point_of_sale(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('kasir.sales.create'))
            ->assertForbidden();
    }

    public function test_customer_cannot_open_the_point_of_sale(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('kasir.sales.create'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_before_opening_the_point_of_sale(): void
    {
        $this->get(route('kasir.sales.create'))
            ->assertRedirect(route('login'));
    }
}

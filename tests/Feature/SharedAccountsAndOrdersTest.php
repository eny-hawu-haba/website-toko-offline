<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SharedAccountsAndOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_registration_creates_a_customer_account_and_signs_them_in(): void
    {
        $response = $this->post(route('register.process'), [
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $user = User::where('email', 'ayu@example.com')->firstOrFail();

        $response->assertRedirect(route('customer.dashboard'));
        $response->assertSessionHas('success');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('customer', $user->role);
        $this->assertNotSame('Password123!', $user->password);
    }

    public function test_guest_homepage_shows_cart_and_about_links_without_a_sign_in_link(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('keranjang'), false)
            ->assertSee('Keranjang')
            ->assertSee(route('promo'), false)
            ->assertSee('Promo')
            ->assertSee(route('about'), false)
            ->assertSee(route('contact'), false)
            ->assertDontSee('id="tentang-kami"', false)
            ->assertSee('id="kontak"', false)
            ->assertSee('Kontak Kami')
            ->assertSee(route('register'), false)
            ->assertDontSee('href="'.route('login').'"', false);
    }

    public function test_guest_can_open_the_about_page(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('toko fashion online')
            ->assertSee('Informasi dan Fitur Website')
            ->assertSee(route('produk'), false)
            ->assertSee(route('promo'), false)
            ->assertSee(route('keranjang'), false)
            ->assertSee(route('contact'), false)
            ->assertSee(route('home'), false)
            ->assertSee('Kembali ke Beranda');
    }

    public function test_guest_can_open_the_contact_page(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Kontak Kami')
            ->assertSee('Email:')
            ->assertSee('Nomor Handphone:')
            ->assertSee('Alamat:')
            ->assertSee('Jam Operasional:')
            ->assertSee('mailto:')
            ->assertSee('tel:');
    }

    public function test_promo_page_shows_only_promotion_content_without_about_or_contact_sections(): void
    {
        $this->get(route('promo'))
            ->assertOk()
            ->assertSee('Promo Spesial')
            ->assertSee(route('produk'), false)
            ->assertDontSee(route('keranjang'), false)
            ->assertSee('Belum ada produk dengan promo saat ini.')
            ->assertDontSee('Tentang Kami')
            ->assertDontSee('Kontak Kami')
            ->assertDontSee('mailto:');
    }

    public function test_shared_login_redirects_each_role_to_its_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $cashier = User::factory()->create([
            'email' => 'cashier@example.com',
            'password' => 'Password123!',
            'role' => 'cashier',
        ]);
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'Password123!',
            'role' => 'customer',
        ]);

        $this->post(route('login.process'), [
            'email' => $admin->email,
            'password' => 'Password123!',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'));
        $this->post(route('login.process'), [
            'email' => $cashier->email,
            'password' => 'Password123!',
        ])->assertRedirect(route('kasir.dashboard'));
        $this->assertAuthenticatedAs($cashier);

        $this->post(route('logout'));
        $this->post(route('login.process'), [
            'email' => $customer->email,
            'password' => 'Password123!',
        ])->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($customer);

        $this->post(route('logout'));
        $this->get(route('login'))->assertOk()->assertSee('satu formulir');
    }

    public function test_role_dashboards_show_profiles_and_allow_logout(): void
    {
        $customer = User::factory()->create([
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Ayu')
            ->assertSee('ayu@example.com')
            ->assertSee('Pelanggan')
            ->assertSee('Keluar');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertDontSee('Daftar Akun')
            ->assertDontSee('Keluar');

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $admin = User::factory()->create([
            'name' => 'Admin Styles',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin Styles')
            ->assertSee('admin@example.com')
            ->assertSee('Keluar')
            ->assertSee('MENU ADMIN')
            ->assertSee('Dashboard Admin')
            ->assertSee('Selamat datang, Admin Styles.')
            ->assertSee(route('admin.products.index'), false)
            ->assertSee(route('admin.settings.edit'), false)
            ->assertSee('Kelola Produk')
            ->assertSee('Riwayat Pembeli')
            ->assertDontSee('Daftar Produk')
            ->assertDontSee('>Dashboard</a>')
            ->assertDontSee('Tambah, edit, hapus, dan lihat semua produk pakaian.');

        $cashier = User::factory()->create([
            'name' => 'Kasir Styles',
            'email' => 'cashier@example.com',
            'role' => 'cashier',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('Kasir Styles')
            ->assertSee('cashier@example.com')
            ->assertSee('Keluar');
    }

    public function test_checkout_records_buyer_and_order_items_and_routes_by_payment_method(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'nama' => 'Basic T-Shirt',
            'kategori' => 'Pakaian',
            'harga' => 75000,
            'stok' => 5,
        ]);
        Promo::create([
            'product_id' => $product->id,
            'nama' => 'Promo Kaos',
            'persentase_diskon' => 20,
            'mulai_pada' => now()->subDay(),
            'berakhir_pada' => now()->addDay(),
            'status' => 'active',
        ]);

        $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    $product->id.'-m' => [
                        'product_id' => $product->id,
                        'jumlah' => 2,
                        'ukuran' => 'M',
                    ],
                ],
            ])
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Rp75.000')
            ->assertSee('Rp60.000')
            ->assertSee('Diskon 20%');

        $response = $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    $product->id.'-m' => [
                        'product_id' => $product->id,
                        'jumlah' => 2,
                        'ukuran' => 'M',
                    ],
                ],
            ])
            ->post(route('checkout.proses'), [
                'nama' => 'Ayu',
                'email' => $customer->email,
                'telepon' => '08123456789',
                'alamat' => 'Sabu Raijua',
                'metode_pembayaran' => 'QRIS',
            ]);

        $order = Order::with('items')->firstOrFail();

        $response->assertRedirect(route('pembayaran.qris'));
        $this->assertSame($customer->id, $order->user_id);
        $this->assertSame('QRIS', $order->payment_method);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame(120000.0, (float) $order->total);
        $this->assertSame('Basic T-Shirt', $order->items->first()->product_name);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertSame('M', $order->items->first()->size);
        $this->assertSame(60000.0, (float) $order->items->first()->price);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stok' => 3]);
        $this->assertNull(session('cart'));

        $this->get(route('pembayaran.qris'))->assertOk()->assertSee($order->order_number);
        $this->post(route('pembayaran.qris.konfirmasi'))
            ->assertRedirect(route('struk'));
        $this->get(route('struk'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Ukuran M')
            ->assertSee('Menunggu Konfirmasi');
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'pending',
        ]);
    }

    public function test_products_page_offers_buy_now_and_cart_icon_without_size_or_quantity_fields(): void
    {
        $sneaker = Product::create([
            'nama' => 'Sneaker Harian',
            'kategori' => 'Sepatu Wanita',
            'harga' => 115000,
            'stok' => 4,
        ]);
        $this->assertSame(
            'PRD-'.str_pad((string) $sneaker->id, 6, '0', STR_PAD_LEFT),
            $sneaker->refresh()->kode_produk,
        );

        Product::create([
            'nama' => 'Kaos Habis',
            'kategori' => 'Pakaian',
            'harga' => 50000,
            'stok' => 0,
        ]);

        $this->get(route('produk'))
            ->assertOk()
            ->assertSee('Sneaker Harian')
            ->assertSee('aria-label="Keranjang Belanja"', false)
            ->assertSee('aria-label="Tambahkan Sneaker Harian ke keranjang"', false)
            ->assertSee('name="beli_sekarang" value="1"', false)
            ->assertSee('Beli sekarang')
            ->assertSee('<svg viewBox="0 0 24 24"', false)
            ->assertDontSee('name="ukuran"', false)
            ->assertDontSee('name="jumlah"', false)
            ->assertSee('Kaos Habis')
            ->assertSee('Stok habis');

        $this->post(route('keranjang.tambah'), [
            'product_id' => $sneaker->id,
        ])->assertRedirect(route('keranjang'));

        $this->assertSame(1, session('cart.'.$sneaker->id.'-36.jumlah'));
        $this->assertSame('36', session('cart.'.$sneaker->id.'-36.ukuran'));
    }

    public function test_cashier_sees_purchase_controls_in_the_catalog_without_a_customer_account(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        Product::create([
            'nama' => 'Kaos untuk Kasir',
            'kategori' => 'Kaos',
            'harga' => 75000,
            'stok' => 3,
        ]);

        $this->actingAs($cashier)
            ->get(route('produk'))
            ->assertOk()
            ->assertSee('aria-label="Tambahkan Kaos untuk Kasir ke keranjang"', false)
            ->assertSee('Beli sekarang')
            ->assertDontSee('Akun pelanggan diperlukan');
    }

    public function test_cart_icon_returns_to_catalog_with_total_cart_quantity_badge(): void
    {
        $product = Product::create([
            'nama' => 'Kaos Keranjang',
            'kategori' => 'Kaos',
            'harga' => 75000,
            'stok' => 4,
        ]);

        $cartRequest = [
            'product_id' => $product->id,
            'kembali_ke_produk' => '1',
        ];

        $this->post(route('keranjang.tambah'), $cartRequest)
            ->assertRedirect(route('produk'));
        $this->post(route('keranjang.tambah'), $cartRequest)
            ->assertRedirect(route('produk'));

        $this->assertSame(2, session('cart.'.$product->id.'-s.jumlah'));

        $this->get(route('produk'))
            ->assertOk()
            ->assertSee('aria-label="Keranjang Belanja, 2 barang"', false)
            ->assertSee('<span class="cart-count" aria-hidden="true">2</span>', false);
    }

    public function test_buy_now_adds_product_to_cart_and_redirects_to_checkout(): void
    {
        $product = Product::create([
            'nama' => 'Kaos Beli Sekarang',
            'kategori' => 'Kaos',
            'harga' => 85000,
            'stok' => 3,
        ]);

        $this->post(route('keranjang.tambah'), [
            'product_id' => $product->id,
            'beli_sekarang' => '1',
        ])->assertRedirect(route('checkout'));

        $this->assertSame(1, session('cart.'.$product->id.'-s.jumlah'));
        $this->assertSame('S', session('cart.'.$product->id.'-s.ukuran'));

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Kaos Beli Sekarang')
            ->assertSee('Rp85.000');
    }

    public function test_glasses_cart_uses_face_size_options_and_defaults_to_one_small_size(): void
    {
        $product = Product::create([
            'nama' => 'Kacamata Hitam',
            'kategori' => 'Aksesori',
            'harga' => 95000,
            'stok' => 4,
        ]);

        $this->get(route('produk'))
            ->assertOk()
            ->assertSee('aria-label="Tambahkan Kacamata Hitam ke keranjang"', false);

        $this->post(route('keranjang.tambah'), [
            'product_id' => $product->id,
        ])->assertRedirect(route('keranjang'));

        $this->assertSame(1, session('cart.'.$product->id.'-s.jumlah'));
        $this->assertSame('S', session('cart.'.$product->id.'-s.ukuran'));

        $this->get(route('keranjang'))
            ->assertOk()
            ->assertSee('value="S" selected', false)
            ->assertSee('S (Small): Wajah kecil.')
            ->assertSee('M (Medium): Wajah sedang.')
            ->assertSee('L (Large): Wajah besar.')
            ->assertDontSee('value="XL"', false);

        $this->post(route('keranjang.tambah'), [
            'product_id' => $product->id,
            'ukuran' => 'XL',
            'jumlah' => 1,
        ])->assertSessionHasErrors('ukuran');
    }

    public function test_product_added_by_admin_is_shown_on_the_public_products_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Stok Minimum')
            ->assertSee('Warna')
            ->assertDontSee('name="merek"', false)
            ->assertDontSee('name="deskripsi"', false)
            ->assertDontSee('name="harga_modal"', false);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'kode_produk' => 'SS-KM-001',
                'nama' => 'Kemeja Baru',
                'merek' => 'Styles Squad',
                'kategori' => 'Pakaian Wanita',
                'ukuran' => 'S, M, L',
                'warna' => 'Hitam, Putih',
                'harga_modal' => 50000,
                'harga' => 85000,
                'stok' => 8,
                'stok_minimum' => 2,
                'deskripsi' => 'Kemeja katun dengan potongan nyaman.',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'kode_produk' => 'SS-KM-001',
            'merek' => 'Styles Squad',
            'ukuran' => 'S, M, L',
            'warna' => 'Hitam, Putih',
            'harga_modal' => 50000,
            'harga' => 85000,
            'stok_minimum' => 2,
            'deskripsi' => 'Kemeja katun dengan potongan nyaman.',
            'status' => 'active',
        ]);

        $this->get(route('produk', ['cari' => 'Kemeja', 'kategori' => 'Pakaian Wanita']))
            ->assertOk()
            ->assertSee('Kemeja Baru')
            ->assertSee('Rp85.000')
            ->assertSee('Merek: Styles Squad')
            ->assertSee('Ukuran: S, M, L')
            ->assertSee('Warna: Hitam, Putih')
            ->assertSee('Kemeja katun dengan potongan nyaman.')
            ->assertDontSee('50000');

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertDontSee('name="merek"', false)
            ->assertDontSee('name="deskripsi"', false)
            ->assertDontSee('name="harga_modal"', false);
    }

    public function test_admin_can_update_product_catalog_fields_and_deactivate_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::create([
            'nama' => 'Kaos Lama',
            'kategori' => 'Kaos',
            'harga' => 70000,
            'stok' => 5,
        ]);
        $code = $product->refresh()->kode_produk;

        $this->actingAs($admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('Kaos Lama')
            ->assertDontSee('name="merek"', false)
            ->assertDontSee('name="deskripsi"', false)
            ->assertDontSee('name="harga_modal"', false);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'kode_produk' => $code,
                'nama' => 'Kaos Baru',
                'merek' => 'Squad',
                'kategori' => 'Kaos',
                'ukuran' => 'XS, S, M',
                'warna' => 'Navy, Putih',
                'harga_modal' => 35000,
                'harga' => 85000,
                'stok' => 2,
                'stok_minimum' => 3,
                'deskripsi' => 'Kaos katun ringan.',
                'status' => 'inactive',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'kode_produk' => $code,
            'nama' => 'Kaos Baru',
            'ukuran' => 'XS, S, M',
            'warna' => 'Navy, Putih',
            'harga_modal' => 35000,
            'stok_minimum' => 3,
            'status' => 'inactive',
        ]);

        $this->get(route('produk'))->assertDontSee('Kaos Baru');
    }

    public function test_storefront_search_hides_inactive_products_and_prevents_adding_them_to_cart(): void
    {
        $availableProduct = Product::create([
            'kode_produk' => 'SS-KC-001',
            'nama' => 'Kacamata Vision',
            'kategori' => 'Aksesori',
            'merek' => 'Vision',
            'harga' => 120000,
            'stok' => 3,
            'status' => 'active',
        ]);
        Product::create([
            'kode_produk' => 'SS-KC-002',
            'nama' => 'Kacamata Tidak Aktif',
            'kategori' => 'Aksesori',
            'merek' => 'Vision',
            'harga' => 100000,
            'stok' => 3,
            'status' => 'inactive',
        ]);
        Product::create([
            'kode_produk' => 'SS-KJ-001',
            'nama' => 'Jaket Vision',
            'kategori' => 'Pakaian',
            'merek' => 'Vision',
            'harga' => 200000,
            'stok' => 2,
            'status' => 'active',
        ]);

        $this->get(route('produk', ['cari' => 'Vision', 'kategori' => 'Aksesori']))
            ->assertOk()
            ->assertSee('Kacamata Vision')
            ->assertDontSee('Kacamata Tidak Aktif')
            ->assertDontSee('Jaket Vision');

        $this->post(route('keranjang.tambah'), [
            'product_id' => Product::where('kode_produk', 'SS-KC-002')->value('id'),
        ])->assertSessionHasErrors('product');

        $this->assertFalse(session()->has('cart'));
    }

    public function test_inactive_products_are_removed_from_existing_carts_with_a_notice(): void
    {
        $product = Product::create([
            'nama' => 'Tas Tidak Aktif',
            'kategori' => 'Aksesori',
            'harga' => 100000,
            'stok' => 2,
            'status' => 'inactive',
        ]);

        $this->withSession([
            'cart' => [
                $product->id.'-s' => [
                    'product_id' => $product->id,
                    'jumlah' => 1,
                    'ukuran' => 'S',
                ],
            ],
        ])->get(route('keranjang'))
            ->assertOk()
            ->assertSee('Produk yang tidak aktif telah dihapus dari keranjang.');

        $this->assertSame([], session('cart'));
    }

    public function test_admin_product_index_filters_by_search_and_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Product::create([
            'kode_produk' => 'SS-TS-001',
            'nama' => 'Kaos Squad',
            'kategori' => 'Kaos',
            'merek' => 'Squad',
            'harga' => 70000,
            'stok' => 2,
            'stok_minimum' => 3,
        ]);
        Product::create([
            'kode_produk' => 'SS-JK-001',
            'nama' => 'Jaket Squad',
            'kategori' => 'Jaket',
            'merek' => 'Squad',
            'harga' => 180000,
            'stok' => 3,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['cari' => 'SS-TS', 'kategori' => 'Kaos']))
            ->assertOk()
            ->assertSee('Kaos Squad')
            ->assertSee('Stok menipis')
            ->assertSee('Tersedia')
            ->assertSee('Selamat datang, '.$admin->name.'.')
            ->assertDontSee('Jaket Squad');
    }

    public function test_cart_adds_and_updates_sizes_and_quantities_using_database_stock(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::create([
            'nama' => 'Hoodie',
            'kategori' => 'Pakaian',
            'harga' => 150000,
            'stok' => 10,
        ]);
        Promo::create([
            'product_id' => $product->id,
            'nama' => 'Promo Hoodie',
            'persentase_diskon' => 20,
            'mulai_pada' => now()->subDay(),
            'berakhir_pada' => now()->addDay(),
            'status' => 'active',
        ]);

        $this->actingAs($customer)->post(route('keranjang.tambah'), [
            'product_id' => $product->id,
            'ukuran' => 'M',
            'jumlah' => 2,
        ])->assertRedirect(route('keranjang'));

        $this->get(route('keranjang'))
            ->assertOk()
            ->assertSee('Rp150.000')
            ->assertSee('Rp120.000')
            ->assertSee('Diskon 20%')
            ->assertSee('Ukuran');

        $this->put(route('keranjang.update', $product->id.'-m'), [
            'ukuran' => 'L',
            'jumlah' => 3,
        ])->assertRedirect(route('keranjang'));

        $this->assertSame(3, session('cart.'.$product->id.'-l.jumlah'));
        $this->assertSame('L', session('cart.'.$product->id.'-l.ukuran'));
        $this->get(route('keranjang'))
            ->assertOk()
            ->assertSee('Rp360.000');

        $this->post(route('keranjang.tambah'), [
            'product_id' => $product->id,
            'ukuran' => 'XL',
            'jumlah' => 8,
        ])->assertSessionHasErrors('jumlah');

        $this->assertSame(3, session('cart.'.$product->id.'-l.jumlah'));
    }

    public function test_guest_can_add_product_to_cart_and_complete_checkout_without_an_account(): void
    {
        $product = Product::create([
            'nama' => 'Sweater',
            'kategori' => 'Pakaian',
            'harga' => 120000,
            'stok' => 4,
        ]);

        $this->post(route('keranjang.tambah'), [
            'product_id' => $product->id,
            'ukuran' => 'L',
            'jumlah' => 2,
        ])
            ->assertRedirect(route('keranjang'))
            ->assertSessionHas('cart.'.$product->id.'-l', [
                'product_id' => $product->id,
                'jumlah' => 2,
                'ukuran' => 'L',
            ]);

        $this->get(route('keranjang'))
            ->assertOk()
            ->assertSee('Sweater');

        $checkoutResponse = $this->get(route('checkout'));

        $checkoutResponse
            ->assertOk()
            ->assertSee('Informasi Pengiriman')
            ->assertSee('Email (Opsional)')
            ->assertDontSee('<label>Email *</label>', false);
        $this->assertDoesNotMatchRegularExpression(
            '/<input\b(?=[^>]*\bname="email")[^>]*\srequired(?:\s|=|>)[^>]*>/i',
            $checkoutResponse->getContent(),
        );

        $this->post(route('checkout.proses'), [
            'nama' => 'Pelanggan Tamu',
            'email' => 'alamat-email-tidak-valid',
            'telepon' => '08123456789',
            'alamat' => 'Sabu Raijua, Nusa Tenggara Timur',
            'metode_pembayaran' => 'QRIS',
        ])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('orders', 0);

        $this->post(route('checkout.proses'), [
            'nama' => 'Pelanggan Tamu',
            'email' => '',
            'telepon' => '08123456789',
            'alamat' => 'Sabu Raijua, Nusa Tenggara Timur',
            'metode_pembayaran' => 'QRIS',
        ])->assertRedirect(route('pembayaran.qris'));

        $order = Order::whereNull('customer_email')->firstOrFail();
        $this->assertNull($order->user_id);
        $this->assertSame(240000.0, (float) $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 2,
        ]);

        $this->get(route('pembayaran.qris'))->assertOk();
    }

    public function test_existing_customer_keeps_guest_cart_after_logging_in(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::create([
            'nama' => 'Celana',
            'kategori' => 'Pakaian',
            'harga' => 95000,
            'stok' => 3,
        ]);

        $this->post(route('keranjang.tambah'), [
            'product_id' => $product->id,
            'ukuran' => 'M',
            'jumlah' => 1,
        ])->assertRedirect(route('keranjang'));

        $this->post(route('login.process'), [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect(route('customer.dashboard'));

        $this->get(route('keranjang'))->assertOk()->assertSee('Celana');
        $this->assertSame(1, session('cart.'.$product->id.'-m.jumlah'));
        $this->assertAuthenticatedAs($customer);
    }

    public function test_cashier_can_add_products_to_their_cart_without_a_customer_account(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $product = Product::create([
            'nama' => 'Kaos',
            'kategori' => 'Pakaian',
            'harga' => 50000,
            'stok' => 5,
        ]);

        $this->actingAs($cashier)
            ->post(route('keranjang.tambah'), [
                'product_id' => $product->id,
                'ukuran' => 'M',
                'jumlah' => 1,
            ])
            ->assertRedirect(route('keranjang'));

        $this->assertSame(1, session('cart.'.$product->id.'-m.jumlah'));
    }

    public function test_checkout_rejects_cart_quantities_that_exceed_stock(): void
    {
        $customer = User::factory()->create();
        $product = Product::create([
            'nama' => 'Cardigan',
            'kategori' => 'Pakaian',
            'harga' => 100000,
            'stok' => 1,
        ]);

        $this->actingAs($customer)
            ->withSession([
                'cart' => [
                    $product->id.'-s' => [
                        'product_id' => $product->id,
                        'jumlah' => 2,
                        'ukuran' => 'S',
                    ],
                ],
            ])
            ->post(route('checkout.proses'), [
                'nama' => 'Ayu',
                'email' => $customer->email,
                'telepon' => '08123456789',
                'alamat' => 'Sabu Raijua',
                'metode_pembayaran' => 'COD',
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stok' => 1]);
    }

    public function test_cod_receipt_shows_paid_status_and_wita_time(): void
    {
        $this->travelTo(Carbon::parse('2026-11-18 07:45:00', 'UTC'));

        $order = Order::create([
            'order_number' => 'SS-20261118-COD12345',
            'customer_name' => 'Ayu',
            'customer_email' => 'ayu@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Sabu Raijua',
            'payment_method' => 'COD',
            'payment_status' => 'pending',
            'status' => 'pending',
            'total' => 50000,
        ]);

        $this->withSession(['order_id' => $order->id])
            ->get(route('struk'))
            ->assertOk()
            ->assertSee('Telah Dibayar')
            ->assertDontSee('Belum Dibayar (COD)')
            ->assertSee('18/11/2026 15:45')
            ->assertSee('Tanggal (WITA)');
    }

    public function test_only_users_with_the_matching_role_can_open_staff_pages(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($cashier)
            ->get(route('kasir.dashboard'))
            ->assertOk();
    }

    public function test_admin_can_confirm_a_recorded_online_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::create([
            'order_number' => 'SS-20261118-TEST1234',
            'customer_name' => 'Ayu',
            'customer_email' => 'ayu@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Sabu Raijua',
            'payment_method' => 'QRIS',
            'payment_status' => 'pending',
            'status' => 'pending',
            'total' => 75000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Tambah Produk');

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Konfirmasi pembayaran')
            ->assertSee('Selamat datang, '.$admin->name.'.');

        $this->patch(route('admin.orders.confirm-payment', $order))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);
    }
}

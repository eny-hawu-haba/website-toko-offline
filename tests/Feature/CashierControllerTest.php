<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_dashboard_shows_live_order_and_sales_totals(): void
    {
        $cashier = User::factory()->create([
            'name' => 'Sari Kasir',
            'email' => 'sari@example.com',
            'role' => 'cashier',
        ]);
        $anotherCashier = User::factory()->create(['role' => 'cashier']);

        $this->createOrder('SS-WEB-001', [
            'status' => 'pending',
            'payment_status' => 'pending',
            'total' => 100000,
        ]);
        $this->createOrder('SS-WEB-002', [
            'status' => 'processing',
            'payment_status' => 'pending',
            'total' => 50000,
        ]);
        $this->createOrder('SS-KSR-001', [
            'cashier_id' => $cashier->id,
            'sales_channel' => 'in_store',
            'payment_method' => 'Tunai',
            'payment_status' => 'paid',
            'status' => 'completed',
            'total' => 25000,
            'cash_received' => 50000,
            'change_given' => 25000,
        ]);
        $this->createOrder('SS-KSR-002', [
            'cashier_id' => $anotherCashier->id,
            'sales_channel' => 'in_store',
            'payment_method' => 'Tunai',
            'payment_status' => 'paid',
            'status' => 'completed',
            'total' => 60000,
            'cash_received' => 60000,
            'change_given' => 0,
        ]);
        $historicalSale = $this->createOrder('SS-KSR-OLD', [
            'cashier_id' => $cashier->id,
            'sales_channel' => 'in_store',
            'payment_method' => 'Tunai',
            'payment_status' => 'paid',
            'status' => 'completed',
            'total' => 90000,
            'cash_received' => 100000,
            'change_given' => 10000,
        ]);
        $historicalSale->forceFill([
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ])->saveQuietly();

        $this->actingAs($cashier)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Kasir')
            ->assertSee('Sari Kasir')
            ->assertSee('sari@example.com')
            ->assertSee('data-metric="incoming-orders">1', false)
            ->assertSee('data-metric="pending-payments">2', false)
            ->assertSee('data-metric="completed-sales">1', false)
            ->assertSee('data-metric="today-sales">Rp25.000', false)
            ->assertSee('Transaksi Baru')
            ->assertSee('Riwayat Transaksi');
    }

    public function test_cashier_dashboard_shows_recent_sales_weekly_chart_and_pending_order_alerts(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $anotherCashier = User::factory()->create(['role' => 'cashier']);

        $this->createOrder('SS-KSR-RECENT', [
            'cashier_id' => $cashier->id,
            'sales_channel' => 'in_store',
            'payment_method' => 'Tunai',
            'payment_status' => 'paid',
            'status' => 'completed',
            'total' => 35000,
        ]);
        $this->createOrder('SS-KSR-OTHER', [
            'cashier_id' => $anotherCashier->id,
            'sales_channel' => 'in_store',
            'payment_method' => 'Tunai',
            'payment_status' => 'paid',
            'status' => 'completed',
            'total' => 50000,
        ]);
        $this->createOrder('SS-KSR-PROCESSING', [
            'cashier_id' => $cashier->id,
            'sales_channel' => 'in_store',
            'payment_method' => 'Tunai',
            'payment_status' => 'pending',
            'status' => 'processing',
            'total' => 10000,
        ]);
        $this->createOrder('SS-WEB-NEEDS-PAYMENT', [
            'customer_name' => 'Ayu',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
        $this->createOrder('SS-WEB-PAID', [
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);
        $this->createOrder('SS-WEB-COD', [
            'payment_method' => 'COD',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        $today = now()->toDateString();

        $this->actingAs($cashier)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('Grafik Penjualan 7 Hari')
            ->assertSee('Transaksi Terbaru')
            ->assertSee('Pesanan Terbaru')
            ->assertSee('data-metric="completed-sales">1', false)
            ->assertSee('data-metric="today-sales">Rp35.000', false)
            ->assertSee('data-recent-order="SS-KSR-RECENT"', false)
            ->assertDontSee('data-recent-order="SS-KSR-OTHER"', false)
            ->assertSee('data-sales-date="'.$today.'" data-sales-amount="35000.00"', false)
            ->assertSee('data-recent-order="SS-WEB-NEEDS-PAYMENT"', false)
            ->assertSee('data-recent-order="SS-WEB-PAID"', false)
            ->assertSee('Belum Dibayar (COD)')
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Lunas')
            ->assertSee('Lihat Semua Pesanan')
            ->assertSee('Ayu');
    }

    public function test_cashier_dashboard_shows_only_the_five_most_recent_online_orders(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        for ($orderNumber = 1; $orderNumber <= 6; $orderNumber++) {
            $order = $this->createOrder(sprintf('SS-WEB-%03d', $orderNumber));
            $createdAt = now()->subMinutes(6 - $orderNumber);
            $order->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ])->saveQuietly();
        }

        $this->actingAs($cashier)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('data-recent-order="SS-WEB-002"', false)
            ->assertSee('data-recent-order="SS-WEB-006"', false)
            ->assertDontSee('data-recent-order="SS-WEB-001"', false);
    }

    public function test_cashier_can_view_all_online_orders_with_distinct_payment_statuses(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $this->createOrder('SS-ALL-COD', [
            'payment_method' => 'COD',
            'payment_status' => 'pending',
        ]);
        $this->createOrder('SS-ALL-TRANSFER', [
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'pending',
        ]);
        $this->createOrder('SS-ALL-PAID', [
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        $this->createOrder('SS-ALL-IN-STORE', [
            'sales_channel' => 'in_store',
            'cashier_id' => $cashier->id,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.orders.index', ['filter' => 'all']))
            ->assertOk()
            ->assertSee('Semua Pesanan')
            ->assertSee('SS-ALL-COD')
            ->assertSee('SS-ALL-TRANSFER')
            ->assertSee('SS-ALL-PAID')
            ->assertDontSee('SS-ALL-IN-STORE')
            ->assertSee('Belum Dibayar (COD)')
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Lunas');
    }

    public function test_cashier_can_confirm_cash_on_delivery_orders_but_not_online_transfer_orders(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);
        $cashOnDeliveryOrder = $this->createOrder('SS-COD-001', [
            'payment_method' => 'COD',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
        $onlineTransferOrder = $this->createOrder('SS-TRF-001', [
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.orders.index', ['filter' => 'confirm']))
            ->assertOk()
            ->assertSee('SS-COD-001')
            ->assertDontSee('SS-TRF-001');

        $this->from(route('kasir.orders.index', ['filter' => 'confirm']))
            ->patch(route('kasir.orders.confirm', $cashOnDeliveryOrder))
            ->assertRedirect(route('kasir.orders.index', ['filter' => 'confirm']));

        $this->assertDatabaseHas('orders', [
            'id' => $cashOnDeliveryOrder->id,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $this->patch(route('kasir.orders.confirm', $onlineTransferOrder))
            ->assertNotFound();

        $this->assertDatabaseHas('orders', [
            'id' => $onlineTransferOrder->id,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
    }

    public function test_dashboard_and_order_management_are_for_cashiers_only(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('kasir.dashboard'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_before_accessing_cashier_dashboard(): void
    {
        $this->get(route('kasir.dashboard'))
            ->assertRedirect(route('login'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createOrder(string $orderNumber, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_number' => $orderNumber,
            'customer_name' => 'Pelanggan',
            'customer_email' => 'pelanggan@example.com',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Ambil di toko',
            'payment_method' => 'QRIS',
            'payment_status' => 'pending',
            'status' => 'pending',
            'sales_channel' => 'online',
            'total' => 100000,
        ], $overrides));
    }
}

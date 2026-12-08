<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_receive_token(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Akun berhasil dibuat.')
            ->assertJsonPath('user.name', 'Ayu')
            ->assertJsonPath('user.email', 'ayu@example.com')
            ->assertJsonPath('user.role', 'customer')
            ->assertJsonStructure(['token']);

        $this->assertDatabaseHas('users', [
            'name' => 'Ayu',
            'email' => 'ayu@example.com',
            'role' => 'customer',
        ]);
    }

    public function test_login_rejects_invalid_credentials_with_422(): void
    {
        $this->postJson('/api/auth/login', [
            'email' => 'unknown@example.com',
            'password' => 'Password123!',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_login_returns_token_and_role(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'Password123!',
            'role' => 'customer',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ])
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', 'customer')
            ->assertJsonStructure(['token']);
    }

    public function test_me_returns_401_without_token(): void
    {
        $this->getJson('/api/auth/me')
            ->assertUnauthorized();
    }

    public function test_me_returns_authenticated_user(): void
    {
        $user = User::factory()->create([
            'role' => 'customer',
        ]);
        Sanctum::actingAs($user);

        $this->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', 'customer');
    }

    public function test_customer_dashboard_returns_only_their_recent_orders(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $otherCustomer = User::factory()->create(['role' => 'customer']);

        Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-CUSTOMER',
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '08123456789',
            'shipping_address' => 'Alamat pelanggan',
            'payment_method' => 'COD',
            'payment_status' => 'pending',
            'status' => 'pending',
            'total' => 100000,
        ]);
        Order::create([
            'user_id' => $otherCustomer->id,
            'order_number' => 'ORD-OTHER',
            'customer_name' => $otherCustomer->name,
            'customer_email' => $otherCustomer->email,
            'customer_phone' => '08123456780',
            'shipping_address' => 'Alamat pelanggan lain',
            'payment_method' => 'COD',
            'payment_status' => 'pending',
            'status' => 'pending',
            'total' => 200000,
        ]);

        Sanctum::actingAs($customer);

        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('user.role', 'customer')
            ->assertJsonPath('summary.order_count', 1)
            ->assertJsonPath('summary.recent_orders.0.order_number', 'ORD-CUSTOMER')
            ->assertJsonMissing(['order_number' => 'ORD-OTHER']);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('flutter-test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Anda berhasil keluar.');

        $this->assertSame(0, $user->tokens()->count());
    }
}

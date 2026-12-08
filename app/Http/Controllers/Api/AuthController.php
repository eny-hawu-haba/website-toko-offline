<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'customer',
        ]);

        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'message' => 'Akun berhasil dibuat.',
            'user' => $this->userData($user),
            'token' => $token,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password tidak sesuai.'],
            ]);
        }

        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'message' => 'Berhasil masuk.',
            'user' => $this->userData($user),
            'token' => $token,
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $this->userData($request->user()),
        ]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();

        $summary = match ($user->role) {
            'customer' => [
                'order_count' => $user->orders()->count(),
                'recent_orders' => $user->orders()
                    ->latest()
                    ->limit(5)
                    ->get(['id', 'order_number', 'status', 'payment_status', 'payment_method', 'total', 'created_at'])
                    ->map(fn (Order $order) => [
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'status' => $order->status,
                        'payment_status' => $order->payment_status,
                        'payment_method' => $order->payment_method,
                        'total' => (float) $order->total,
                        'created_at' => $order->created_at,
                    ]),
            ],
            'cashier' => [
                'incoming_orders' => Order::where('status', 'pending')->count(),
                'pending_payments' => Order::where('payment_status', 'pending')->count(),
                'completed_today' => Order::where('status', 'completed')
                    ->whereDate('created_at', today())
                    ->count(),
                'sales_today' => (float) Order::where('status', 'completed')
                    ->whereDate('created_at', today())
                    ->sum('total'),
            ],
            'admin' => [
                'product_count' => Product::count(),
                'active_product_count' => Product::where('status', 'active')->count(),
                'active_promo_count' => Promo::where('status', 'active')->count(),
                'incoming_order_count' => Order::where('status', 'pending')->count(),
            ],
            default => [],
        };

        return response()->json([
            'user' => $this->userData($user),
            'summary' => $summary,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Anda berhasil keluar.',
        ]);
    }

    private function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];
    }
}

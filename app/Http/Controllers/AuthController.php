<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectForRole(Auth::user()->role);
        }

        return view('login');
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectForRole($request->user()->role);
        }

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->role === 'customer' && session()->has('pending_purchase')) {
            return redirect()->route('keranjang.pending');
        }

        return $this->redirectForRole($request->user()->role);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectForRole(Auth::user()->role);
        }

        return view('register');
    }

    public function register(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectForRole($request->user()->role);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if (session()->has('pending_purchase')) {
            return redirect()->route('keranjang.pending');
        }

        return redirect()->route('customer.dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di Styles Squad!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil keluar.');
    }

    private function redirectForRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'cashier' => redirect()->route('kasir.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}

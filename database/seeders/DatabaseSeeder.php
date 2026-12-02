<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        foreach ([
            ['name' => 'Administrator', 'email' => config('staff.admin.email'), 'password' => config('staff.admin.password'), 'role' => 'admin'],
            ['name' => 'Kasir', 'email' => config('staff.cashier.email'), 'password' => config('staff.cashier.password'), 'role' => 'cashier'],
            ['name' => 'Pelanggan Styles Squad', 'email' => config('staff.customer.email'), 'password' => config('staff.customer.password'), 'role' => 'customer'],
        ] as $account) {
            if (blank($account['email']) && blank($account['password'])) {
                continue;
            }

            if (blank($account['email']) || blank($account['password'])) {
                throw new \InvalidArgumentException("Email dan password untuk akun {$account['role']} harus diisi bersama.");
            }

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                ],
            );
        }
    }
}

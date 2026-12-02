<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('cashier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sales_channel')->default('online')->index();
            $table->decimal('cash_received', 12, 2)->nullable();
            $table->decimal('change_given', 12, 2)->nullable();
            $table->string('customer_email')->nullable()->change();
            $table->string('customer_phone', 30)->nullable()->change();
            $table->text('shipping_address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('orders')->whereNull('customer_email')->update([
            'customer_email' => '-',
        ]);
        DB::table('orders')->whereNull('customer_phone')->update([
            'customer_phone' => '-',
        ]);
        DB::table('orders')->whereNull('shipping_address')->update([
            'shipping_address' => 'Transaksi langsung di toko',
        ]);

        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_email')->nullable(false)->change();
            $table->string('customer_phone', 30)->nullable(false)->change();
            $table->text('shipping_address')->nullable(false)->change();
            $table->dropForeign(['cashier_id']);
            $table->dropColumn(['cashier_id', 'sales_channel', 'cash_received', 'change_given']);
        });
    }
};

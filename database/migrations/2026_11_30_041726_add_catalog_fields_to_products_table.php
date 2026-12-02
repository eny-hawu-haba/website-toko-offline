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
        Schema::table('products', function (Blueprint $table) {
            $table->string('kode_produk')->nullable()->unique();
            $table->string('merek')->nullable();
            $table->string('ukuran')->nullable();
            $table->string('warna')->nullable();
            $table->decimal('harga_modal', 12, 2)->nullable();
            $table->unsignedInteger('stok_minimum')->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('active');
        });

        DB::table('products')
            ->whereNull('kode_produk')
            ->orderBy('id')
            ->chunkById(100, function ($products): void {
                foreach ($products as $product) {
                    DB::table('products')
                        ->where('id', $product->id)
                        ->update([
                            'kode_produk' => 'PRD-'.str_pad((string) $product->id, 6, '0', STR_PAD_LEFT),
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['kode_produk']);
            $table->dropColumn([
                'kode_produk',
                'merek',
                'ukuran',
                'warna',
                'harga_modal',
                'stok_minimum',
                'deskripsi',
                'status',
            ]);
        });
    }
};

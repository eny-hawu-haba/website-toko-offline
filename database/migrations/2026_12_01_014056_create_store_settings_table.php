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
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name', 100);
            $table->string('tagline');
            $table->string('email');
            $table->string('phone', 30);
            $table->text('address');
            $table->string('operating_hours');
            $table->string('hero_eyebrow', 100);
            $table->string('hero_title', 100);
            $table->string('hero_highlight', 100);
            $table->text('hero_description');
            $table->string('promo_title');
            $table->text('promo_description');
            $table->timestamps();
        });

        DB::table('store_settings')->insert([
            'id' => 1,
            'store_name' => 'STYLES SQUAD',
            'tagline' => 'Gaya Kamu, Cerita Kamu.',
            'email' => 'stylessquad.store@gmail.com',
            'phone' => '085182413400',
            'address' => 'Sabu Raijua, Nusa Tenggara Timur, Indonesia.',
            'operating_hours' => 'Senin - Sabtu: 09:00 - 21:00 WITA',
            'hero_eyebrow' => 'WELCOME TO STYLES SQUAD',
            'hero_title' => 'TEMUKAN GAYA',
            'hero_highlight' => 'FAVORITMU',
            'hero_description' => 'Gaya Kamu, Cerita Kamu. Temukan berbagai pilihan pakaian modern, nyaman, dan menarik untuk melengkapi penampilanmu setiap hari.',
            'promo_title' => 'Upgrade Gayamu Bersama Styles Squad!',
            'promo_description' => 'Jelajahi koleksi fashion pilihan dan temukan gaya yang mencerminkan dirimu.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};

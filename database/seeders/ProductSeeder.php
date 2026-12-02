<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'nama' => 'Basic T-Shirt',
                'kategori' => 'Kaos',
                'harga' => 75000,
                'stok' => 20,
                'foto' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=700',
            ],
            [
                'nama' => 'Premium Hoodie',
                'kategori' => 'Hoodie',
                'harga' => 150000,
                'stok' => 20,
                'foto' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=700',
            ],
            [
                'nama' => 'Casual Jeans',
                'kategori' => 'Celana',
                'harga' => 180000,
                'stok' => 20,
                'foto' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=700',
            ],
            [
                'nama' => 'Streetwear',
                'kategori' => 'Fashion',
                'harga' => 120000,
                'stok' => 20,
                'foto' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=700',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['nama' => $product['nama']],
                $product,
            );
        }

        $additionalProducts = [
            ['nama' => 'Kaos Graphic Urban', 'kategori' => 'Kaos', 'harga' => 139000, 'stok' => 16, 'foto' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Kaos Polo Classic', 'kategori' => 'Kaos', 'harga' => 155000, 'stok' => 20, 'foto' => 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Kaos Lengan Panjang Basic', 'kategori' => 'Kaos', 'harga' => 119000, 'stok' => 22, 'foto' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Kemeja Oxford Pria', 'kategori' => 'Kemeja', 'harga' => 189000, 'stok' => 14, 'foto' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Kemeja Linen Santai', 'kategori' => 'Kemeja', 'harga' => 219000, 'stok' => 12, 'foto' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Blouse Puff Sleeve', 'kategori' => 'Blouse', 'harga' => 179000, 'stok' => 15, 'foto' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Blouse Basic Wanita', 'kategori' => 'Blouse', 'harga' => 149000, 'stok' => 19, 'foto' => 'https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Crop Top Ribbed', 'kategori' => 'Atasan Wanita', 'harga' => 109000, 'stok' => 21, 'foto' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Jaket Denim Klasik', 'kategori' => 'Jaket', 'harga' => 289000, 'stok' => 11, 'foto' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Jaket Bomber Casual', 'kategori' => 'Jaket', 'harga' => 319000, 'stok' => 10, 'foto' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Cardigan Rajut', 'kategori' => 'Cardigan', 'harga' => 239000, 'stok' => 12, 'foto' => 'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Outerwear Trench', 'kategori' => 'Outer', 'harga' => 399000, 'stok' => 8, 'foto' => 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Celana Cargo Utility', 'kategori' => 'Celana', 'harga' => 269000, 'stok' => 12, 'foto' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Celana Jogger Fleece', 'kategori' => 'Celana', 'harga' => 199000, 'stok' => 18, 'foto' => 'https://images.unsplash.com/photo-1627225924765-552d49cf47ad?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Celana Kulot Flow', 'kategori' => 'Celana Wanita', 'harga' => 189000, 'stok' => 15, 'foto' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Celana High-Waist', 'kategori' => 'Celana Wanita', 'harga' => 229000, 'stok' => 13, 'foto' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Celana Pendek Casual', 'kategori' => 'Celana', 'harga' => 149000, 'stok' => 20, 'foto' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Dress Midi Floral', 'kategori' => 'Dress', 'harga' => 299000, 'stok' => 10, 'foto' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Dress Casual A-Line', 'kategori' => 'Dress', 'harga' => 259000, 'stok' => 11, 'foto' => 'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Tunik Linen', 'kategori' => 'Tunik', 'harga' => 239000, 'stok' => 12, 'foto' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Sneakers Court Classic', 'kategori' => 'Sepatu', 'harga' => 349000, 'stok' => 9, 'foto' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Tote Bag Canvas', 'kategori' => 'Tas', 'harga' => 129000, 'stok' => 17, 'foto' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Sling Bag Everyday', 'kategori' => 'Tas', 'harga' => 189000, 'stok' => 13, 'foto' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Backpack Urban', 'kategori' => 'Tas', 'harga' => 259000, 'stok' => 10, 'foto' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Topi Baseball Classic', 'kategori' => 'Aksesori', 'harga' => 99000, 'stok' => 20, 'foto' => 'https://images.unsplash.com/photo-1521369909029-2afed882baee?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Bucket Hat', 'kategori' => 'Aksesori', 'harga' => 109000, 'stok' => 18, 'foto' => 'https://images.unsplash.com/photo-1543076447-215ad9ba6923?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Scarf Satin', 'kategori' => 'Aksesori', 'harga' => 89000, 'stok' => 22, 'foto' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Kacamata Frame Square', 'kategori' => 'Kacamata', 'harga' => 159000, 'stok' => 14, 'foto' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Jam Tangan Minimalis', 'kategori' => 'Aksesori', 'harga' => 279000, 'stok' => 8, 'foto' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=80'],
        ];

        foreach ($additionalProducts as $product) {
            $product['merek'] = 'Styles Squad';
            $product['ukuran'] = in_array($product['kategori'], ['Aksesori', 'Tas'], true)
                ? 'All Size'
                : null;
            $product['stok_minimum'] = 3;
            $product['deskripsi'] = "Produk {$product['kategori']} pilihan dari Styles Squad untuk melengkapi gaya sehari-hari.";
            $product['status'] = 'active';

            Product::firstOrCreate(
                ['nama' => $product['nama']],
                $product,
            );
        }
    }
}

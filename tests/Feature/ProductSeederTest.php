<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_seeder_excludes_products_with_duplicate_or_missing_photos(): void
    {
        $this->seed(ProductSeeder::class);

        $unwantedPhotoProducts = [
            'Kaos Oversize Minimalis',
            'Kemeja Flanel Kotak',
            'Sweater Crewneck',
            'Celana Chino Slim Fit',
            'Rok Midi Plisket',
            'Rok Denim A-Line',
            'Rok Mini Casual',
            'Sneakers Running Lite',
            'Sneakers Canvas Low',
            'Loafers Casual',
            'Sandal Slides Everyday',
            'Sandal Strap Minimal',
            'Flat Shoes Everyday',
            'Heels Block 5cm',
            'Ikat Pinggang Casual',
            'Setelan Casual Two-Piece',
            'Vest Knit',
        ];

        $this->assertSame(33, Product::query()->where('status', 'active')->count());
        $this->assertSame(0, Product::query()->whereIn('nama', $unwantedPhotoProducts)->count());

        $photoIdentifiers = Product::query()
            ->where('foto', 'like', 'https://images.unsplash.com/%')
            ->pluck('foto')
            ->map(static fn (string $photo): string => explode('?', $photo, 2)[0]);

        $this->assertCount($photoIdentifiers->count(), $photoIdentifiers->unique());

        $this->get(route('produk'))
            ->assertOk()
            ->assertViewHas('products', function (Collection $products): bool {
                return $products->count() === 33
                    && $products->every(fn (Product $product): bool => $product->status === 'active');
            });
    }

    public function test_rerunning_product_seeder_does_not_duplicate_catalog_items(): void
    {
        $this->seed(ProductSeeder::class);
        $productCount = Product::query()->count();

        $this->seed(ProductSeeder::class);

        $this->assertSame($productCount, Product::query()->count());
    }
}

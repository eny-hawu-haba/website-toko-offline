<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Jumlah seluruh produk')
                ->icon('heroicon-o-shopping-bag')
                ->color('primary'),

            Stat::make('Total Kategori', Category::count())
                ->description('Jumlah kategori toko')
                ->icon('heroicon-o-rectangle-stack')
                ->color('success'),

            Stat::make('Produk Aktif', Product::where('is_active', true)->count())
                ->description('Produk yang ditampilkan')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Total Stok', Product::sum('stock'))
                ->description('Jumlah stok seluruh produk')
                ->icon('heroicon-o-cube')
                ->color('warning'),
        ];
    }
}

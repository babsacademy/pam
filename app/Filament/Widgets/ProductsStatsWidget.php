<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductsStatsWidget extends BaseWidget
{
    protected ?string $heading = '🐟 Gestion du Stock';
    
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $inactiveProducts = Product::where('is_active', false)->count();
        $lowStockProducts = Product::where('stock_kg', '<', 5)->where('is_active', true)->count();
        $outOfStockProducts = Product::where('stock_kg', '<=', 0)->where('is_active', true)->count();
        $freshToday = Product::where('is_fresh_today', true)->where('is_active', true)->count();
        
        $totalStockKg = Product::where('is_active', true)->sum('stock_kg');
        $activeRate = $totalProducts > 0 ? round(($activeProducts / $totalProducts) * 100, 1) : 0;

        return [
            Stat::make('📊 Catalogue Total', $totalProducts)
                ->description(sprintf('%d actifs (%s%%) • %d inactifs', $activeProducts, $activeRate, $inactiveProducts))
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('info'),

            Stat::make('✨ Frais du Jour', $freshToday)
                ->description($freshToday > 0 ? 'Arrivages du matin' : 'Aucun arrivage signalé')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color($freshToday > 0 ? 'success' : 'gray'),

            Stat::make('⚠️ Stock Faible', $lowStockProducts)
                ->description($lowStockProducts > 0 ? 'Moins de 5 kg disponible' : 'Stocks corrects')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockProducts > 0 ? 'warning' : 'success'),

            Stat::make('🚫 Rupture Stock', $outOfStockProducts)
                ->description($outOfStockProducts > 0 ? 'Nécessitent un réapprovisionnement' : 'Aucune rupture')
                ->descriptionIcon($outOfStockProducts > 0 ? 'heroicon-m-x-circle' : 'heroicon-m-check-circle')
                ->color($outOfStockProducts > 0 ? 'danger' : 'success'),
        ];
    }
}

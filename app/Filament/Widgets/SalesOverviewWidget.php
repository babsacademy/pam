<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class SalesOverviewWidget extends BaseWidget
{
    protected ?string $heading = '💰 Chiffre d\'Affaires';
    
    protected static ?int $sort = 1;
    
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $today = Order::whereDate('created_at', Carbon::today())
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
            
        $yesterday = Order::whereDate('created_at', Carbon::yesterday())
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
            
        $todayDiff = $yesterday > 0 ? (($today - $yesterday) / $yesterday) * 100 : 0;
        
        $thisMonth = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
            
        $lastMonth = Order::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->whereNotIn('status', ['cancelled'])
            ->sum('total');
            
        $monthDiff = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : 0;
        
        $allTime = Order::whereNotIn('status', ['cancelled'])->sum('total');

        return [
            Stat::make('Ventes du Jour', $this->formatCurrency($today))
                ->description($todayDiff >= 0 
                    ? sprintf('+%.1f%% par rapport à hier', $todayDiff)
                    : sprintf('%.1f%% par rapport à hier', $todayDiff))
                ->descriptionIcon($todayDiff >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($this->getTodayChart())
                ->color($todayDiff >= 0 ? 'success' : 'danger'),

            Stat::make('Ventes du Mois', $this->formatCurrency($thisMonth))
                ->description($monthDiff >= 0 
                    ? sprintf('+%.1f%% vs mois précédent', $monthDiff)
                    : sprintf('%.1f%% vs mois précédent', $monthDiff))
                ->descriptionIcon($monthDiff >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($this->getMonthChart())
                ->color($monthDiff >= 0 ? 'success' : 'warning'),

            Stat::make('Ventes Totales', $this->formatCurrency($allTime))
                ->description('Chiffre d\'affaires cumulé')
                ->descriptionIcon('heroicon-m-banknotes')
                ->chart($this->getAllTimeChart())
                ->color('info'),
        ];
    }
    
    private function getTodayChart(): array
    {
        $hours = [];
        for ($i = 0; $i < 24; $i++) {
            $hourSales = Order::whereDate('created_at', Carbon::today())
                // use raw HOUR() to avoid accidental column name comparisons
                ->whereRaw('HOUR(`created_at`) = ?', [$i])
                ->whereNotIn('status', ['cancelled'])
                ->sum('total');
            $hours[] = (float) $hourSales;
        }
        return $hours;
    }
    
    private function getMonthChart(): array
    {
        $days = [];
        for ($i = 0; $i < 30; $i++) {
            $daySales = Order::whereDate('created_at', Carbon::now()->subDays($i))
                ->whereNotIn('status', ['cancelled'])
                ->sum('total');
            $days[] = (float) $daySales;
        }
        return array_reverse($days);
    }
    
    private function getAllTimeChart(): array
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthSales = Order::whereMonth('created_at', Carbon::now()->subMonths($i)->month)
                ->whereYear('created_at', Carbon::now()->subMonths($i)->year)
                ->whereNotIn('status', ['cancelled'])
                ->sum('total');
            $months[] = (float) $monthSales;
        }
        return $months;
    }

    private function formatCurrency(float $amount): string
    {
        $rounded = (int) round($amount);

        return number_format($rounded, 0, ',', ' ') . ' F CFA';
    }
}

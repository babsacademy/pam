<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class OrdersStatsWidget extends BaseWidget
{
    protected ?string $heading = '📦 État des Commandes';
    
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $pendingOrders = Order::where('status', 'pending')->count();
        $confirmedOrders = Order::where('status', 'confirmed')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        
        $totalOrders = $pendingOrders + $confirmedOrders + $shippedOrders + $deliveredOrders;
        
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();
        $deliveryRate = $totalOrders > 0 ? round(($deliveredOrders / $totalOrders) * 100, 1) : 0;

        return [
            Stat::make('⏳ En Attente', $pendingOrders)
                ->description($pendingOrders > 0 ? 'Nécessitent une confirmation' : 'Aucune commande en attente')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingOrders > 5 ? 'danger' : 'warning')
                ->extraAttributes([
                    'class' => $pendingOrders > 0 ? 'pulse' : '',
                ]),

            Stat::make('✅ Confirmées', $confirmedOrders)
                ->description('En cours de préparation')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),

            Stat::make('🚚 En Livraison', $shippedOrders)
                ->description('En route vers le client')
                ->descriptionIcon('heroicon-m-truck')
                ->color('primary'),

            Stat::make('🎉 Livrées', $deliveredOrders)
                ->description(sprintf('Taux: %s%%', $deliveryRate))
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
        ];
    }
}

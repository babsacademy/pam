<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Tableau de Bord';
    
    protected string $view = 'filament.pages.dashboard';
    
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';
    
    protected static ?string $navigationLabel = 'Tableau de Bord';
    
    protected static ?int $navigationSort = -2;

    public function getHeading(): string
    {
        return 'Tableau de Bord - Poissonnerie Al Maktoum';
    }

    public function getSubheading(): ?string
    {
        return 'Vue d\'ensemble de votre activité en temps réel';
    }

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\SalesOverviewWidget::class,
            \App\Filament\Widgets\OrdersStatsWidget::class,
            \App\Filament\Widgets\ProductsStatsWidget::class,
            \App\Filament\Widgets\RecentOrdersWidget::class,
            \App\Filament\Widgets\SalesChartWidget::class,
            \App\Filament\Widgets\TopProductsWidget::class,
        ];
    }
    
    public function getColumns(): int | array
    {
        return 2;
    }
}

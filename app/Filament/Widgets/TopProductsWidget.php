<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\OrderItem;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class TopProductsWidget extends BaseWidget
{
    protected static ?int $sort = 6;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = '⭐ Produits les Plus Vendus';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->select([
                        'products.id',
                        'products.name',
                        'products.category_id',
                        'products.image_path',
                        'products.price_per_kg',
                        'products.is_active',
                        'products.stock_kg'
                    ])
                    ->selectRaw('COALESCE(SUM(order_items.quantity_kg), 0) as total_sold')
                    ->selectRaw('COALESCE(COUNT(DISTINCT order_items.order_id), 0) as orders_count')
                    ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                    ->groupBy([
                        'products.id',
                        'products.name',
                        'products.category_id',
                        'products.image_path',
                        'products.price_per_kg',
                        'products.is_active',
                        'products.stock_kg'
                    ])
                    ->orderByDesc('total_sold')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\Layout\Stack::make([
                    Tables\Columns\ImageColumn::make('image_url')
                        ->label('Image')
                        ->circular()
                        ->size(60)
                        ->defaultImageUrl(asset('assets/images/logo-al-maktoum.svg')),

                    Tables\Columns\TextColumn::make('name')
                        ->label('Produit')
                        ->searchable()
                        ->weight('bold')
                        ->size('sm'),

                    Tables\Columns\TextColumn::make('category.name')
                        ->label('Catégorie')
                        ->badge()
                        ->color('info')
                        ->size('xs'),
                ])->space(2),

                Tables\Columns\TextColumn::make('total_sold')
                    ->label('Quantité Vendue')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 1, ',', ' ') . ' kg')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\TextColumn::make('orders_count')
                    ->label('Nb. Commandes')
                    ->formatStateUsing(fn ($state) => $state . ' commande' . ($state > 1 ? 's' : ''))
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('price_per_kg')
                    ->label('Prix/kg')
                    ->formatStateUsing(fn ($state) => number_format($state, 0, ',', ' ') . ' F CFA')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),

                Tables\Columns\TextColumn::make('stock_kg')
                    ->label('Stock Actuel')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 1, ',', ' ') . ' kg')
                    ->color(fn ($state) => match(true) {
                        $state <= 0 => 'danger',
                        $state < 5 => 'warning',
                        default => 'success',
                    })
                    ->weight(fn ($state) => $state < 5 ? 'bold' : 'normal')
                    ->sortable(),
            ])
            ->defaultSort('total_sold', 'desc')
            ->paginated([10]);
    }
}

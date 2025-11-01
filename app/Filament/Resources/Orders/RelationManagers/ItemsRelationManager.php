<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Helpers\CurrencyHelper;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product_name')
                    ->label('Produit')
                    ->searchable(),
                TextColumn::make('quantity_kg')
                    ->label('Quantité (kg)')
                    ->numeric(2),
                TextColumn::make('price_per_kg')
                    ->label('Prix / kg')
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state)),
                TextColumn::make('line_total')
                    ->label('Total de ligne')
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state)),
            ])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}

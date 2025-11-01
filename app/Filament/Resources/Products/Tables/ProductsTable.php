<?php

namespace App\Filament\Resources\Products\Tables;

use App\Helpers\CurrencyHelper;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->wrap()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                SpatieMediaLibraryImageColumn::make('primary')
                    ->label('Image')
                    ->collection('primary')
                    ->conversion('thumb')
                    ->visibility('public'),
                TextColumn::make('price_per_kg')
                    ->label('Prix standard')
                    ->numeric()
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state))
                    ->sortable(),
                TextColumn::make('promo_price_per_kg')
                    ->label('Prix du jour')
                    ->numeric()
                    ->formatStateUsing(fn ($state) => filled($state) ? CurrencyHelper::format($state) : '—')
                    ->sortable(),
                TextColumn::make('stock_kg')
                    ->label('Stock (kg)')
                    ->numeric()
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 1, ',', ' ') . ' kg')
                    ->sortable(),
                IconColumn::make('is_fresh_today')
                    ->label('Frais du jour')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Publié')
                    ->boolean(),
                TextColumn::make('display_order')
                    ->label('Ordre')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Mis à jour le')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

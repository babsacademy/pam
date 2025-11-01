<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('hero_image_path')
                    ->label('Image actuelle')
                    ->disk('public')
                    ->height('120px')
                    ->circular(false),
                TextColumn::make('hero_image_alt')
                    ->label('Texte alternatif')
                    ->default('—'),
                TextColumn::make('phone_primary')
                    ->label('Téléphone principal')
                    ->copyable()
                    ->toggleable(),
                TextColumn::make('contact_email')
                    ->label('Email')
                    ->copyable()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Modifier'),
            ])
            ->emptyStateHeading('Aucun paramètre')
            ->emptyStateDescription('Ajoutez une ligne manuellement en base si nécessaire.');
    }
}

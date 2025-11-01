<?php

namespace App\Filament\Resources\DeliveryZones\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DeliveryZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom de la zone')
                    ->required()
                    ->maxLength(150),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(150)
                    ->unique(ignoreRecord: true),
                TextInput::make('city')
                    ->label('Ville')
                    ->maxLength(150)
                    ->default('Nouakchott'),
                TextInput::make('area')
                    ->label('Quartier')
                    ->maxLength(150),
                TextInput::make('delivery_fee')
                    ->label('Frais de livraison (XOF)')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                TextInput::make('estimated_time')
                    ->label('Délai estimé')
                    ->maxLength(150),
                TextInput::make('display_order')
                    ->label("Ordre d'affichage")
                    ->numeric()
                    ->default(0),
                Textarea::make('notes')
                    ->label('Notes (visibles checkout)')
                    ->rows(3)
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Zone active')
                    ->default(true),
            ]);
    }
}

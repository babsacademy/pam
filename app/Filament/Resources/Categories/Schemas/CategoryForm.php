<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(150)
                    ->live(debounce: 500)
                    ->afterStateUpdated(function (callable $set, ?string $state): void {
                        $set('slug', Str::slug((string) $state));
                    }),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(150)
                    ->helperText(__('Utilisé dans les URLs, généré automatiquement depuis le nom.')),
                TextInput::make('icon')
                    ->default(null)
                    ->helperText(__('Emoji ou classe FontAwesome (ex: fa-fish).')),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('display_order')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
            ]);
    }
}

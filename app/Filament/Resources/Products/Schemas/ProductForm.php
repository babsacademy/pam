<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('category_id')
                    ->label('Catégorie')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpan(1),
                TextInput::make('name')
                    ->label('Nom du produit')
                    ->required()
                    ->maxLength(150)
                    ->live(debounce: 500)
                    ->afterStateUpdated(function (Set $set, ?string $state, Get $get): void {
                        if (filled($get('slug'))) {
                            return;
                        }

                        $set('slug', Str::slug($state ?? ''));
                    })
                    ->columnSpan(1),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(150)
                    ->unique(ignoreRecord: true)
                    ->columnSpan(1),
                TextInput::make('sku')
                    ->label('SKU (facultatif)')
                    ->maxLength(50)
                    ->columnSpan(1),
                Textarea::make('short_description')
                    ->label('Résumé (cartes produits)')
                    ->rows(2)
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Description complète')
                    ->rows(6)
                    ->columnSpanFull(),
                TextInput::make('price_per_kg')
                    ->label('Prix standard')
                    ->numeric()
                    ->required()
                    ->suffix('XOF / kg')
                    ->helperText('Prix catalogue appliqué par défaut.')
                    ->columnSpan(1),
                TextInput::make('promo_price_per_kg')
                    ->label('Prix du jour (optionnel)')
                    ->numeric()
                    ->suffix('XOF / kg')
                    ->helperText('Saisir un prix pour surligner la promotion “Prix du jour”.')
                    ->columnSpan(1),
                TextInput::make('stock_kg')
                    ->label('Stock disponible')
                    ->numeric()
                    ->required()
                    ->suffix('kg')
                    ->default(0.0)
                    ->columnSpan(1),
                Toggle::make('is_fresh_today')
                    ->label('Afficher “Frais du jour”')
                    ->inline(false)
                    ->columnSpan(1),
                Toggle::make('is_active')
                    ->label('Produit publié')
                    ->inline(false)
                    ->columnSpan(1),
                TextInput::make('display_order')
                    ->label('Ordre d’affichage')
                    ->numeric()
                    ->default(0)
                    ->helperText('Plus le chiffre est petit, plus le produit apparaît haut dans les listes.')
                    ->columnSpan(1),
                SpatieMediaLibraryFileUpload::make('primary')
                    ->label('Image principale')
                    ->collection('primary')
                    ->image()
                    ->responsiveImages()
                    ->conversion('medium')
                    ->panelLayout('integrated')
                    ->imagePreviewHeight('200')
                    ->helperText('Format recommandé 3:2 · Taille max 2 Mo.')
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('gallery')
                    ->label('Galerie photos')
                    ->collection('gallery')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->responsiveImages()
                    ->conversion('thumb')
                    ->panelLayout('grid')
                    ->imagePreviewHeight('180')
                    ->columnSpanFull(),
            ]);
    }
}

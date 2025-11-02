<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Informations de la Commande')
                    ->description('Détails généraux de la commande')
                    ->icon('heroicon-o-shopping-cart')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Numéro de Commande')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->placeholder('CMD-20241028-001')
                            ->helperText('Numéro unique de référence')
                            ->columnSpan(1),
                            
                        Select::make('status')
                            ->label('Statut')
                            ->options(Order::STATUSES)
                            ->required()
                            ->default('pending')
                            ->native(false)
                            ->columnSpan(1),
                            
                        DateTimePicker::make('placed_at')
                            ->label('Date de Commande')
                            ->default(now())
                            ->seconds(false)
                            ->displayFormat('d/m/Y H:i')
                            ->columnSpan(1),
                            
                        Select::make('payment_method')
                            ->label('Mode de Paiement')
                            ->options([
                                'cash' => '💵 Espèces',
                                'card' => '💳 Carte Bancaire',
                                'mobile' => '📱 Mobile Money',
                                'transfer' => '🏦 Virement',
                            ])
                            ->native(false)
                            ->columnSpan(1),
                            
                        Toggle::make('paid')
                            ->label('Commande Payée')
                            ->inline(false)
                            ->default(false)
                            ->columnSpan(1),
                    ]),
                    
                Section::make('Informations Client')
                    ->description('Coordonnées du client')
                    ->icon('heroicon-o-user')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Nom Complet')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Jean Dupont')
                            ->columnSpan(1),
                            
                        TextInput::make('customer_phone')
                            ->label('Téléphone')
                            ->tel()
                            ->required()
                            ->placeholder('78 454 43 43')
                            ->maxLength(20)
                            ->columnSpan(1),
                            
                        TextInput::make('customer_email')
                            ->label('Email (optionnel)')
                            ->email()
                            ->placeholder('client@example.com')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
                    
                Section::make('Livraison')
                    ->description('Adresse et détails de livraison')
                    ->icon('heroicon-o-truck')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        TextInput::make('delivery_address')
                            ->label('Adresse de Livraison')
                            ->maxLength(500)
                            ->placeholder('123 Rue de la République')
                            ->columnSpanFull(),
                            
                        TextInput::make('delivery_city')
                            ->label('Ville')
                            ->maxLength(100)
                            ->placeholder('Dakar')
                            ->columnSpan(1),
                            
                        TextInput::make('delivery_zone')
                            ->label('Zone')
                            ->maxLength(100)
                            ->placeholder('Plateau')
                            ->columnSpan(1),
                            
                        Textarea::make('delivery_notes')
                            ->label('Instructions de Livraison')
                            ->rows(3)
                            ->placeholder('Notes spéciales pour le livreur...')
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ]),
                    
                Section::make('Facturation')
                    ->description('Montants et calculs')
                    ->icon('heroicon-o-banknotes')
                    ->collapsible()
                    ->columns(2)
                    ->schema([
                        TextInput::make('subtotal')
                            ->label('Sous-total')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->suffix('F CFA')
                            ->helperText('Total avant frais et réductions')
                            ->columnSpan(1),
                            
                        TextInput::make('delivery_fee')
                            ->label('Frais de Livraison')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->suffix('F CFA')
                            ->columnSpan(1),
                            
                        TextInput::make('discount_amount')
                            ->label('Réduction')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->suffix('F CFA')
                            ->helperText('Montant de la remise accordée')
                            ->columnSpan(1),
                            
                        TextInput::make('total')
                            ->label('Total Final')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->suffix('F CFA')
                            ->extraAttributes(['class' => 'font-bold text-lg'])
                            ->columnSpan(1),
                    ]),
            ]);
    }
}

<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Helpers\CurrencyHelper;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = '🛒 Dernières Commandes';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('Numéro')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer_phone')
                    ->label('Téléphone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match($state) {
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'shipped' => 'gray',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'secondary',
                    })
                    ->formatStateUsing(fn (string $state): string => Order::STATUSES[$state] ?? ucfirst($state)),

                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->label('Valider')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Order $record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Confirmer la commande')
                    ->modalDescription('Valider et passer le statut à «\u00a0Confirmée\u00a0» ?')
                    ->action(fn (Order $record) => $record->update(['status' => 'confirmed'])),
                Action::make('deliver')
                    ->label('Livrer')
                    ->icon('heroicon-o-truck')
                    ->color('info')
                    ->visible(fn (Order $record) => in_array($record->status, ['confirmed', 'shipped']))
                    ->requiresConfirmation()
                    ->modalHeading('Marquer comme livrée')
                    ->modalDescription('Confirmer la livraison de cette commande ?')
                    ->action(fn (Order $record) => $record->update(['status' => 'delivered'])),
                Action::make('cancel')
                    ->label('Annuler')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Order $record) => ! in_array($record->status, ['cancelled', 'delivered']))
                    ->requiresConfirmation()
                    ->modalHeading('Annuler la commande')
                    ->modalDescription('Êtes-vous sûr de vouloir annuler cette commande ?')
                    ->action(fn (Order $record) => $record->update(['status' => 'cancelled'])),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10]);
    }
}

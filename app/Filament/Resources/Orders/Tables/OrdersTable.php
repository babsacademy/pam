<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Helpers\CurrencyHelper;
use App\Models\Order;
use App\Services\OrderService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('N° Commande')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Numéro copié')
                    ->weight('bold'),
                TextColumn::make('status_label')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (Order $record) => match ($record->status) {
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'shipped' => 'gray',
                        'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'secondary',
                    })
                    ->sortable(query: function ($query, string $direction) {
                        return $query->orderBy('status', $direction);
                    }),
                    
                TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('customer_phone')
                    ->label('Téléphone')
                    ->searchable()
                    ->icon('heroicon-o-phone')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('customer_email')
                    ->label('Email')
                    ->searchable()
                    ->icon('heroicon-o-envelope')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('delivery_city')
                    ->label('Ville')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('delivery_zone')
                    ->label('Zone')
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('subtotal')
                    ->label('Sous-total')
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('delivery_fee')
                    ->label('Frais Livraison')
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('discount_amount')
                    ->label('Réduction')
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state))
                    ->sortable()
                    ->color('success')
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => CurrencyHelper::format($state))
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),
                    
                IconColumn::make('paid')
                    ->label('Payé')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                    
                TextColumn::make('payment_method_label')
                    ->label('Paiement')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('placed_at')
                    ->label('Date Commande')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->since()
                    ->description(fn (Order $record): string => $record->placed_at->diffForHumans()),
                    
                TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('updated_at')
                    ->label('Mise à jour le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(Order::STATUSES)
                    ->multiple(),
                    
                TernaryFilter::make('paid')
                    ->label('Paiement')
                    ->placeholder('Tous')
                    ->trueLabel('Payées')
                    ->falseLabel('Non payées'),
                    
                SelectFilter::make('payment_method')
                    ->label('Mode de Paiement')
                    ->options(Order::PAYMENT_METHODS),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->label('✅ Confirmer')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Order $record) => $record->canBeConfirmed())
                    ->requiresConfirmation()
                    ->modalHeading('Confirmer la Commande')
                    ->modalDescription('Êtes-vous sûr de vouloir confirmer cette commande ?')
                    ->modalSubmitActionLabel('Oui, confirmer')
                    ->action(function (Order $record) {
                        try {
                            app(OrderService::class)->updateStatus($record, 'confirmed');
                            Notification::make()
                                ->success()
                                ->title('Commande confirmée')
                                ->body("La commande {$record->order_number} a été confirmée.")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Erreur')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
                    
                Action::make('ship')
                    ->label('🚚 Expédier')
                    ->icon('heroicon-o-truck')
                    ->color('info')
                    ->visible(fn (Order $record) => $record->canBeShipped())
                    ->requiresConfirmation()
                    ->modalHeading('Expédier la Commande')
                    ->modalDescription('Marquer cette commande comme expédiée ?')
                    ->modalSubmitActionLabel('Oui, expédier')
                    ->action(function (Order $record) {
                        try {
                            app(OrderService::class)->updateStatus($record, 'shipped');
                            Notification::make()
                                ->success()
                                ->title('Commande expédiée')
                                ->body("La commande {$record->order_number} a été expédiée.")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Erreur')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
                    
                Action::make('deliver')
                    ->label('🎉 Livrer')
                    ->icon('heroicon-o-gift')
                    ->color('success')
                    ->visible(fn (Order $record) => $record->canBeDelivered())
                    ->requiresConfirmation()
                    ->modalHeading('Marquer Comme Livrée')
                    ->modalDescription('Confirmer que cette commande a été livrée au client ?')
                    ->modalSubmitActionLabel('Oui, livrée')
                    ->action(function (Order $record) {
                        try {
                            app(OrderService::class)->updateStatus($record, 'delivered');
                            Notification::make()
                                ->success()
                                ->title('Commande livrée')
                                ->body("La commande {$record->order_number} a été livrée avec succès.")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Erreur')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
                    
                Action::make('cancel')
                    ->label('❌ Annuler')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Order $record) => $record->canBeCancelled())
                    ->requiresConfirmation()
                    ->modalHeading('Annuler la Commande')
                    ->modalDescription('⚠️ Cette action annulera la commande et restaurera le stock. Continuer ?')
                    ->modalSubmitActionLabel('Oui, annuler')
                    ->action(function (Order $record) {
                        try {
                            app(OrderService::class)->updateStatus($record, 'cancelled');
                            Notification::make()
                                ->warning()
                                ->title('Commande annulée')
                                ->body("La commande {$record->order_number} a été annulée et le stock a été restauré.")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Erreur')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

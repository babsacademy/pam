<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Helpers\CurrencyHelper;
use App\Models\Order;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;
    
    protected function getHeaderActions(): array
    {
        return [];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Commande')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('order_number')->label('Numéro'),
                        TextEntry::make('status_label')
                            ->label('Statut')
                            ->badge()
                            ->color(fn (Order $record) => match ($record->status) {
                                'pending' => 'warning',
                                'confirmed' => 'info',
                                'shipped' => 'secondary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('placed_at')
                            ->label('Commandé le')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime('d/m/Y H:i')
                            ->hidden(fn (Order $record) => ! $record->created_at),
                    ]),

                Section::make('Client')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('customer_name')->label('Nom'),
                        TextEntry::make('customer_phone')->label('Téléphone'),
                        TextEntry::make('customer_email')
                            ->label('Email')
                            ->icon('heroicon-o-envelope')
                            ->hidden(fn (Order $record) => empty($record->customer_email)),
                    ]),

                Section::make('Livraison')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('delivery_zone')
                            ->label('Zone')
                            ->formatStateUsing(fn (Order $record) => $record->deliveryZone?->label ?? $record->delivery_zone ?? 'Retrait sur place'),
                        TextEntry::make('delivery_fee')
                            ->label('Frais')
                            ->formatStateUsing(fn ($state) => CurrencyHelper::format($state)),
                        TextEntry::make('delivery_address')
                            ->label('Adresse')
                            ->columnSpanFull()
                            ->markdown()
                            ->hidden(fn (Order $record) => empty($record->delivery_address)),
                        TextEntry::make('delivery_notes')
                            ->label('Notes')
                            ->columnSpanFull()
                            ->hidden(fn (Order $record) => empty($record->delivery_notes)),
                    ]),

                Section::make('Totaux')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('subtotal')
                            ->label('Sous-total')
                            ->formatStateUsing(fn ($state) => CurrencyHelper::format($state)),
                        TextEntry::make('delivery_fee')
                            ->label('Livraison')
                            ->formatStateUsing(fn ($state) => CurrencyHelper::format($state)),
                        TextEntry::make('total')
                            ->label('Total')
                            ->formatStateUsing(fn ($state) => CurrencyHelper::format($state))
                            ->badge()
                            ->color('success'),
                    ]),

                Section::make('Historique des statuts')
                    ->schema([
                        RepeatableEntry::make('status_timeline')
                            ->hiddenLabel()
                            ->getStateUsing(fn () => $this->getStatusTimeline())
                            ->schema([
                                TextEntry::make('label')
                                    ->badge()
                                    ->color(fn (string $state): string => str_starts_with($state, '✅') ? 'success' : 'gray'),
                                TextEntry::make('date')
                                    ->label('Date')
                                    ->formatStateUsing(fn (?Carbon $state) => $state?->format('d/m/Y H:i') ?? '—'),
                            ]),
                    ]),
            ]);
    }

    protected function getStatusTimeline(): array
    {
        /** @var Order $order */
        $order = $this->record;
        $statuses = array_keys(Order::STATUSES);
        $currentIndex = array_search($order->status, $statuses, true) ?: 0;

        return collect($statuses)
            ->map(function (string $status, int $index) use ($currentIndex, $order) {
                $label = Order::STATUSES[$status] ?? ucfirst($status);
                $completed = $index <= $currentIndex;
                $date = match ($status) {
                    'pending' => $order->placed_at ?? $order->created_at,
                    default => $completed ? $order->updated_at : null,
                };

                return [
                    'label' => $label,
                    'completed' => $completed,
                    'date' => $date ? Carbon::parse($date) : null,
                ];
            })
            ->all();
    }
}

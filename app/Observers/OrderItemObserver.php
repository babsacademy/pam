<?php

namespace App\Observers;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class OrderItemObserver
{
    /**
     * Handle the OrderItem "creating" event.
     */
    public function creating(OrderItem $item): void
    {
        // Calculer automatiquement le line_total
        if ($item->line_total === 0 || $item->line_total === null) {
            $item->line_total = $item->price_per_kg * $item->quantity_kg;
        }

        // Récupérer et stocker le nom du produit si non défini
        if (empty($item->product_name) && $item->product_id) {
            $product = Product::find($item->product_id);
            if ($product) {
                $item->product_name = $product->name;
            }
        }
    }

    /**
     * Handle the OrderItem "created" event.
     */
    public function created(OrderItem $item): void
    {
        // Diminuer le stock du produit
        if ($item->product_id) {
            $product = Product::find($item->product_id);
            if ($product && $product->hasStock($item->quantity_kg)) {
                $product->decreaseStock($item->quantity_kg);
                
                Log::info("Stock diminué", [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item->quantity_kg,
                    'remaining_stock' => $product->fresh()->stock_kg,
                ]);
            } else {
                Log::warning("Stock insuffisant ou produit introuvable", [
                    'product_id' => $item->product_id,
                    'quantity_requested' => $item->quantity_kg,
                ]);
            }
        }

        // Recalculer les totaux de la commande
        if ($item->order) {
            $item->order->recalculateTotals();
        }
    }

    /**
     * Handle the OrderItem "updating" event.
     */
    public function updating(OrderItem $item): void
    {
        // Recalculer le line_total si prix ou quantité change
        if ($item->isDirty(['price_per_kg', 'quantity_kg'])) {
            $item->line_total = $item->price_per_kg * $item->quantity_kg;
        }

        // Si la quantité change, ajuster le stock
        if ($item->isDirty('quantity_kg')) {
            $oldQuantity = $item->getOriginal('quantity_kg');
            $newQuantity = $item->quantity_kg;
            $difference = $newQuantity - $oldQuantity;

            if ($item->product_id && $difference != 0) {
                $product = Product::find($item->product_id);
                if ($product) {
                    if ($difference > 0) {
                        // Augmentation de quantité : diminuer le stock
                        $product->decreaseStock($difference);
                    } else {
                        // Diminution de quantité : augmenter le stock
                        $product->increaseStock(abs($difference));
                    }
                }
            }
        }
    }

    /**
     * Handle the OrderItem "updated" event.
     */
    public function updated(OrderItem $item): void
    {
        // Recalculer les totaux de la commande si montant change
        if ($item->wasChanged('line_total')) {
            if ($item->order) {
                $item->order->recalculateTotals();
            }
        }
    }

    /**
     * Handle the OrderItem "deleted" event.
     */
    public function deleted(OrderItem $item): void
    {
        // Remettre le stock du produit
        if ($item->product_id) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->increaseStock($item->quantity_kg);
                
                Log::info("Stock restauré après suppression d'item", [
                    'product_id' => $product->id,
                    'quantity_restored' => $item->quantity_kg,
                ]);
            }
        }

        // Recalculer les totaux de la commande
        if ($item->order) {
            $item->order->recalculateTotals();
        }
    }

    /**
     * Handle the OrderItem "restored" event.
     */
    public function restored(OrderItem $item): void
    {
        // Diminuer à nouveau le stock
        if ($item->product_id) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->decreaseStock($item->quantity_kg);
            }
        }

        // Recalculer les totaux
        if ($item->order) {
            $item->order->recalculateTotals();
        }
    }
}

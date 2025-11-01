<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Handle the Order "creating" event.
     */
    public function creating(Order $order): void
    {
        // S'assurer que placed_at est défini
        if (empty($order->placed_at)) {
            $order->placed_at = now();
        }

        // Calculer automatiquement le total si non défini
        if ($order->total === 0 || $order->total === null) {
            $order->total = ($order->subtotal ?? 0) 
                + ($order->delivery_fee ?? 0) 
                - ($order->discount_amount ?? 0);
        }
    }

    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        Log::info("Nouvelle commande créée", [
            'order_number' => $order->order_number,
            'customer' => $order->customer_name,
            'total' => $order->total,
        ]);

        // Ici vous pourriez déclencher une notification
        // event(new OrderCreated($order));
    }

    /**
     * Handle the Order "updating" event.
     */
    public function updating(Order $order): void
    {
        // Recalculer le total si subtotal, delivery_fee ou discount change
        if ($order->isDirty(['subtotal', 'delivery_fee', 'discount_amount'])) {
            $order->total = $order->subtotal + $order->delivery_fee - $order->discount_amount;
        }

        // Si le statut change vers "delivered", marquer comme payé si cash
        if ($order->isDirty('status') && $order->status === 'delivered') {
            if ($order->payment_method === 'cash' && !$order->paid) {
                $order->paid = true;
            }
        }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Loguer les changements de statut
        if ($order->wasChanged('status')) {
            Log::info("Statut de commande mis à jour", [
                'order_number' => $order->order_number,
                'old_status' => $order->getOriginal('status'),
                'new_status' => $order->status,
            ]);

            // Ici vous pourriez envoyer une notification au client
            // event(new OrderStatusChanged($order));
        }

        // Loguer si le paiement est confirmé
        if ($order->wasChanged('paid') && $order->paid) {
            Log::info("Paiement confirmé pour la commande", [
                'order_number' => $order->order_number,
                'amount' => $order->total,
                'payment_method' => $order->payment_method,
            ]);
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        Log::warning("Commande supprimée", [
            'order_number' => $order->order_number,
            'customer' => $order->customer_name,
        ]);
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        Log::info("Commande restaurée", [
            'order_number' => $order->order_number,
        ]);
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        Log::warning("Commande supprimée définitivement", [
            'order_number' => $order->order_number,
        ]);
    }
}

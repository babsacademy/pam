<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\DeliveryZone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class OrderService
{
    /**
     * Créer une nouvelle commande avec ses items
     *
     * @param array $orderData Données de la commande
     * @param array $items Items de la commande [{product_id, quantity_kg}, ...]
     * @return Order
     * @throws Exception
     */
    public function createOrder(array $orderData, array $items): Order
    {
        return DB::transaction(function () use ($orderData, $items) {
            // Créer la commande
            $order = Order::create([
                'customer_name' => $orderData['customer_name'],
                'customer_phone' => $orderData['customer_phone'],
                'customer_email' => $orderData['customer_email'] ?? null,
                'delivery_zone_id' => $orderData['delivery_zone_id'] ?? null,
                'delivery_address' => $orderData['delivery_address'] ?? null,
                'delivery_city' => $orderData['delivery_city'] ?? null,
                'delivery_zone' => $orderData['delivery_zone'] ?? null,
                'delivery_notes' => $orderData['delivery_notes'] ?? null,
                'delivery_fee' => $orderData['delivery_fee'] ?? 0,
                'discount_amount' => $orderData['discount_amount'] ?? 0,
                'payment_method' => $orderData['payment_method'] ?? null,
                'status' => 'pending',
                'paid' => false,
            ]);

            // Ajouter les items
            $subtotal = 0;
            foreach ($items as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                // Vérifier le stock
                if (!$product->hasStock($itemData['quantity_kg'])) {
                    throw new Exception("Stock insuffisant pour le produit: {$product->name}");
                }

                // Utiliser le prix promotionnel si disponible
                $pricePerKg = $product->promo_price_per_kg ?? $product->price_per_kg;
                $lineTotal = $pricePerKg * $itemData['quantity_kg'];
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price_per_kg' => $pricePerKg,
                    'quantity_kg' => $itemData['quantity_kg'],
                    'line_total' => $lineTotal,
                ]);
            }

            // Mettre à jour les totaux
            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal + $order->delivery_fee - $order->discount_amount,
            ]);

            Log::info("Commande créée avec succès", [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'items_count' => count($items),
                'total' => $order->total,
            ]);

            return $order->fresh(['items', 'deliveryZone']);
        });
    }

    /**
     * Mettre à jour le statut d'une commande
     *
     * @param Order $order
     * @param string $newStatus
     * @return Order
     * @throws Exception
     */
    public function updateStatus(Order $order, string $newStatus): Order
    {
        if (!array_key_exists($newStatus, Order::STATUSES)) {
            throw new Exception("Statut invalide: {$newStatus}");
        }

        // Vérifications de transition
        switch ($newStatus) {
            case 'confirmed':
                if (!$order->canBeConfirmed()) {
                    throw new Exception("La commande ne peut pas être confirmée dans son état actuel");
                }
                break;

            case 'shipped':
                if (!$order->canBeShipped()) {
                    throw new Exception("La commande ne peut pas être expédiée dans son état actuel");
                }
                break;

            case 'delivered':
                if (!$order->canBeDelivered()) {
                    throw new Exception("La commande ne peut pas être marquée comme livrée dans son état actuel");
                }
                break;

            case 'cancelled':
                if (!$order->canBeCancelled()) {
                    throw new Exception("La commande ne peut plus être annulée");
                }
                
                // Restaurer le stock lors de l'annulation
                $this->restoreStock($order);
                break;
        }

        $order->update(['status' => $newStatus]);

        Log::info("Statut de commande mis à jour", [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'new_status' => $newStatus,
        ]);

        return $order->fresh();
    }

    /**
     * Restaurer le stock des produits d'une commande annulée
     *
     * @param Order $order
     * @return void
     */
    protected function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increaseStock($item->quantity_kg);
                
                Log::info("Stock restauré", [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity_kg,
                ]);
            }
        }
    }

    /**
     * Calculer les frais de livraison en fonction de la zone
     *
     * @param int|null $deliveryZoneId
     * @return float
     */
    public function calculateDeliveryFee(?int $deliveryZoneId): float
    {
        if (!$deliveryZoneId) {
            return 0;
        }

        $zone = DeliveryZone::find($deliveryZoneId);
        
        return $zone ? (float) $zone->delivery_fee : 0;
    }

    /**
     * Appliquer un code promo (à implémenter selon vos besoins)
     *
     * @param Order $order
     * @param string $promoCode
     * @return float Montant de la réduction
     */
    public function applyPromoCode(Order $order, string $promoCode): float
    {
        // TODO: Implémenter la logique des codes promo
        // Pour l'instant, retourne 0
        return 0;
    }

    /**
     * Marquer une commande comme payée
     *
     * @param Order $order
     * @param string|null $paymentMethod
     * @return Order
     */
    public function markAsPaid(Order $order, ?string $paymentMethod = null): Order
    {
        $order->update([
            'paid' => true,
            'payment_method' => $paymentMethod ?? $order->payment_method,
        ]);

        Log::info("Commande marquée comme payée", [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $order->payment_method,
            'amount' => $order->total,
        ]);

        return $order->fresh();
    }

    /**
     * Obtenir le résumé des ventes pour une période
     *
     * @param string $period 'today'|'week'|'month'|'year'
     * @return array
     */
    public function getSalesSummary(string $period = 'today'): array
    {
        $query = Order::whereNotIn('status', ['cancelled']);

        switch ($period) {
            case 'today':
                $query->today();
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->thisMonth();
                break;
            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
        }

        return [
            'total_orders' => $query->count(),
            'total_revenue' => $query->sum('total'),
            'average_order_value' => $query->avg('total'),
            'paid_orders' => $query->paid()->count(),
            'pending_orders' => $query->pending()->count(),
        ];
    }
}

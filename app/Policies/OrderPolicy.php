<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Tous les utilisateurs authentifiés peuvent voir la liste
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        // Tous peuvent voir les détails
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Tous peuvent créer des commandes
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        // Seules les commandes non livrées et non annulées peuvent être modifiées
        return !in_array($order->status, ['delivered', 'cancelled']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        // Seules les commandes en attente peuvent être supprimées
        // En production, vous pourriez vouloir restreindre davantage
        return $order->status === 'pending';
    }

    /**
     * Determine whether the user can confirm the order.
     */
    public function confirm(User $user, Order $order): bool
    {
        return $order->canBeConfirmed();
    }

    /**
     * Determine whether the user can ship the order.
     */
    public function ship(User $user, Order $order): bool
    {
        return $order->canBeShipped();
    }

    /**
     * Determine whether the user can deliver the order.
     */
    public function deliver(User $user, Order $order): bool
    {
        return $order->canBeDelivered();
    }

    /**
     * Determine whether the user can cancel the order.
     */
    public function cancel(User $user, Order $order): bool
    {
        return $order->canBeCancelled();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        // À implémenter si vous utilisez SoftDeletes
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        // Seuls les super admins peuvent supprimer définitivement
        // return $user->isAdmin(); // À adapter selon votre logique
        return false;
    }
}

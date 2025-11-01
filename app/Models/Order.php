<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    public const PAYMENT_METHODS = [
        'cash' => 'Espèces',
        'card' => 'Carte Bancaire',
        'mobile' => 'Mobile Money',
        'transfer' => 'Virement',
    ];

    protected $fillable = [
        'order_number',
        'status',
        'customer_name',
        'customer_phone',
        'customer_email',
        'delivery_zone_id',
        'delivery_address',
        'delivery_city',
        'delivery_zone',
        'delivery_notes',
        'subtotal',
        'delivery_fee',
        'discount_amount',
        'total',
        'paid',
        'payment_method',
        'placed_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid' => 'boolean',
        'placed_at' => 'datetime',
    ];

    protected $with = ['items'];

    protected $appends = ['status_label', 'payment_method_label'];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }

            if (empty($order->placed_at)) {
                $order->placed_at = now();
            }
        });
    }

    /**
     * Relation : Items de commande
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relation : Zone de livraison
     */
    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    /**
     * Scope : Commandes en attente
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope : Commandes confirmées
     */
    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope : Commandes expédiées
     */
    public function scopeShipped(Builder $query): Builder
    {
        return $query->where('status', 'shipped');
    }

    /**
     * Scope : Commandes livrées
     */
    public function scopeDelivered(Builder $query): Builder
    {
        return $query->where('status', 'delivered');
    }

    /**
     * Scope : Commandes annulées
     */
    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope : Commandes complétées (livrées)
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'delivered');
    }

    /**
     * Scope : Commandes actives (non annulées, non livrées)
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['cancelled', 'delivered']);
    }

    /**
     * Scope : Commandes payées
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('paid', true);
    }

    /**
     * Scope : Commandes non payées
     */
    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('paid', false);
    }

    /**
     * Scope : Commandes d'aujourd'hui
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope : Commandes de ce mois
     */
    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }

    /**
     * Accessor : Label du statut
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Accessor : Label du mode de paiement
     */
    public function getPaymentMethodLabelAttribute(): ?string
    {
        return $this->payment_method 
            ? (self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst($this->payment_method))
            : null;
    }

    /**
     * Vérifier si la commande peut être confirmée
     */
    public function canBeConfirmed(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Vérifier si la commande peut être expédiée
     */
    public function canBeShipped(): bool
    {
        return $this->status === 'confirmed';
    }

    /**
     * Vérifier si la commande peut être livrée
     */
    public function canBeDelivered(): bool
    {
        return in_array($this->status, ['confirmed', 'shipped']);
    }

    /**
     * Vérifier si la commande peut être annulée
     */
    public function canBeCancelled(): bool
    {
        return !in_array($this->status, ['delivered', 'cancelled']);
    }

    /**
     * Recalculer les totaux de la commande
     */
    public function recalculateTotals(): void
    {
        $this->subtotal = $this->items->sum('line_total');
        $this->total = $this->subtotal + $this->delivery_fee - $this->discount_amount;
        $this->save();
    }

    /**
     * Générer un numéro de commande unique
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'CMD';
        $date = now()->format('Ymd');
        
        do {
            $random = Str::upper(Str::random(6));
            $orderNumber = "{$prefix}-{$date}-{$random}";
        } while (static::where('order_number', $orderNumber)->exists());
        
        return $orderNumber;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $zones = DeliveryZone::active()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return view('checkout', [
            'zones' => $zones,
        ]);
    }

    public function zones(): JsonResponse
    {
        $zones = DeliveryZone::active()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
                'city',
                'area',
                'delivery_fee',
                'estimated_time',
                'notes',
            ]);

        return response()->json([
            'data' => $zones,
        ]);
    }

    public function syncCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'nullable|array',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity_kg' => 'required|numeric|min:0.25',
        ]);

        Session::put('cart.items', $validated['items'] ?? []);

        return response()->json([
            'status' => 'ok',
        ]);
    }

    public function sessionCart(): JsonResponse
    {
        $items = (array) Session::get('cart.items', []);

        $productIds = collect($items)->pluck('product_id')->filter()->unique();
        $products = $productIds->isEmpty()
            ? collect()
            : Product::whereIn('id', $productIds)->get(['id', 'name', 'price_per_kg', 'promo_price_per_kg', 'stock_kg']);

        $normalized = collect($items)
            ->filter(fn ($item) => isset($item['product_id'], $item['quantity_kg']))
            ->map(function ($item) use ($products) {
                $product = $products->firstWhere('id', $item['product_id']);
                $price = $product ? (float) ($product->promo_price_per_kg ?? $product->price_per_kg) : (float) ($item['price_per_kg'] ?? 0);
                $quantity = round((float) $item['quantity_kg'], 2);
                $lineTotal = round($price * $quantity, 2);

                return [
                    'product_id' => $item['product_id'],
                    'name' => $product?->name,
                    'price_per_kg' => $price,
                    'quantity_kg' => $quantity,
                    'line_total' => $lineTotal,
                    'stock_kg' => $product?->stock_kg,
                ];
            })
            ->values();

        return response()->json([
            'items' => $normalized,
            'totals' => [
                'subtotal' => $normalized->sum('line_total'),
                'items_count' => $normalized->count(),
                'total_weight' => $normalized->sum('quantity_kg'),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer.first_name' => 'required|string|max:120',
            'customer.last_name' => 'required|string|max:120',
            'customer.phone' => 'required|string|max:30',
            'customer.email' => 'nullable|email|max:191',
            'delivery.method' => 'required|in:pickup,home',
            'delivery.zone_id' => 'nullable|integer|exists:delivery_zones,id',
            'delivery.address' => 'nullable|string|max:255',
            'delivery.city' => 'nullable|string|max:120',
            'delivery.notes' => 'nullable|string|max:500',
            'payment.method' => 'required|string|max:120',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity_kg' => 'required|numeric|min:0.25',
        ]);

        $customer = $validated['customer'];
        $delivery = $validated['delivery'];
        $payment = $validated['payment'];
        $itemsInput = $validated['items'];

        if ($delivery['method'] === 'home' && empty($delivery['zone_id'])) {
            return response()->json([
                'message' => 'Veuillez sélectionner une zone de livraison.',
                'errors' => [
                    'delivery.zone_id' => ['La zone de livraison est obligatoire.'],
                ],
            ], 422);
        }

        $zone = null;
        if (! empty($delivery['zone_id'])) {
            $zone = DeliveryZone::active()->find($delivery['zone_id']);

            if (! $zone) {
                return response()->json([
                    'message' => 'La zone de livraison choisie n’est plus disponible.',
                ], 422);
            }
        }

        $products = Product::whereIn('id', collect($itemsInput)->pluck('product_id')->all())
            ->get(['id', 'name', 'price_per_kg', 'promo_price_per_kg', 'stock_kg']);

        if ($products->count() !== count($itemsInput)) {
            return response()->json([
                'message' => 'Certains produits ne sont plus disponibles.',
            ], 422);
        }

        $orderData = [];
        $orderItems = [];
        $subtotal = 0;
        $totalWeight = 0;

        foreach ($itemsInput as $item) {
            $product = $products->firstWhere('id', $item['product_id']);
            $quantity = round((float) $item['quantity_kg'], 2);

            if ($product && $product->stock_kg !== null && (float) $product->stock_kg < $quantity) {
                return response()->json([
                    'message' => "Le produit {$product->name} n'a pas suffisamment de stock.",
                ], 422);
            }

            $price = (float) ($product->promo_price_per_kg ?? $product->price_per_kg);
            $lineTotal = round($price * $quantity, 2);

            $subtotal += $lineTotal;
            $totalWeight += $quantity;

            $orderItems[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price_per_kg' => $price,
                'quantity_kg' => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        $deliveryFee = $zone ? (float) $zone->delivery_fee : 0;

        $orderNumber = $this->generateOrderNumber();

        $customerName = trim($customer['first_name'] . ' ' . $customer['last_name']);

        $orderPayload = [
            'order_number' => $orderNumber,
            'status' => 'pending',
            'customer_name' => $customerName,
            'customer_phone' => $customer['phone'],
            'customer_email' => $customer['email'] ?? null,
            'delivery_zone_id' => $zone?->id,
            'delivery_address' => $delivery['method'] === 'home' ? ($delivery['address'] ?? null) : null,
            'delivery_city' => $delivery['method'] === 'home' ? ($delivery['city'] ?? null) : null,
            'delivery_zone' => $zone?->label ?? ucfirst($delivery['method']),
            'delivery_notes' => $delivery['notes'] ?? null,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'discount_amount' => 0,
            'total' => $subtotal + $deliveryFee,
            'paid' => false,
            'payment_method' => $payment['method'] ?? null,
            'placed_at' => Carbon::now(),
        ];

        $order = DB::transaction(function () use ($orderPayload, $orderItems, $products) {
            /** @var \App\Models\Order $order */
            $order = Order::create($orderPayload);

            foreach ($orderItems as $item) {
                $order->items()->create($item);

                $product = $products->firstWhere('id', $item['product_id']);
                if ($product && $product->stock_kg !== null) {
                    $product->decrement('stock_kg', $item['quantity_kg']);
                }
            }

            return $order->fresh(['items']);
        });

        Session::forget('cart.items');

        return response()->json([
            'status' => 'success',
            'order_number' => $order->order_number,
            'redirect_url' => route('confirmation', $order),
        ]);
    }

    public function confirmation(Order $order)
    {
        $order->load(['items', 'deliveryZone']);

        return view('confirmation', [
            'order' => $order,
        ]);
    }

    protected function generateOrderNumber(): string
    {
        $prefix = 'ORD-' . Carbon::now()->format('Ymd');
        $random = Str::upper(Str::random(4));

        return $prefix . '-' . $random;
    }
}

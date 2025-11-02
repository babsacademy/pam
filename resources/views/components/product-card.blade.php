@php
        $productUrl = route('products.show', $product);
        $imageUrl = $product->image_url;
        $price = number_format($product->effective_price_per_kg, 0, ',', ' ');
        $baseClasses = $compact
            ? 'bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow overflow-hidden'
            : 'bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow overflow-hidden flex flex-col h-full';
@endphp

<article class="{{ $baseClasses }}"
         data-product-id="{{ $product->id }}"
         data-product-name="{{ $product->name }}"
         data-price="{{ $product->effective_price_per_kg }}"
         data-stock="{{ $product->stock_kg }}"
         data-product-url="{{ $productUrl }}"
>
        <div class="relative bg-gray-100 overflow-hidden group">
            <a href="{{ $productUrl }}" class="block w-full">
                <figure class="w-full aspect-[4/3] md:aspect-[3/2] overflow-hidden">
                    <x-product-image 
                        :src="$imageUrl"
                        :alt="$product->name"
                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                </figure>
            </a>

            <div class="absolute top-2 left-2 flex flex-col gap-2">
                @if ($product->is_fresh_today)
                    <span class="bg-green-500/90 text-white text-xs font-bold px-2 py-1 rounded shadow">
                        <i class="fas fa-star mr-1"></i>Frais du jour
                    </span>
                @endif

                <span class="bg-[#0D2E45]/90 text-white text-xs px-2 py-1 rounded shadow">
                    {{ $product->category?->name ?? 'Produit' }}
                </span>
            </div>

            @if ($product->is_low_stock)
                <div class="absolute top-2 right-2">
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded shadow animate-pulse">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Stock limité
                    </span>
                </div>
            @endif
        </div>

        <div class="p-4 @unless($compact) flex-1 flex flex-col @endunless">
            <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">
                <a href="{{ $productUrl }}" class="hover:text-[#0D2E45] transition">
                    {{ $product->name }}
                </a>
            </h3>

            <p class="text-sm text-gray-600 mb-3 line-clamp-2 @unless($compact) flex-1 @endunless">
                {{ $product->short_description ?? 'Produit frais sélectionné par Poissonnerie Al Maktoum.' }}
            </p>

            <div class="flex items-baseline justify-between mb-4">
                <div>
                    <span class="text-2xl font-bold text-[#0D2E45]">{{ $price }}</span>
                    <span class="text-sm text-gray-600 ml-1">F CFA / kg</span>
                </div>
                <div class="text-xs text-gray-500 text-right">
                    <i class="fas fa-box mr-1"></i>
                    {{ number_format($product->stock_kg, 2, ',', ' ') }} kg
                </div>
            </div>

            @if ($showAddToCart)
                <div class="border-t pt-3 space-y-3">
                    <div class="flex items-center justify-between">
                        <label for="{{ 'qty-' . $product->id }}" class="text-sm font-medium text-gray-700">Quantité (kg):</label>
                        <div class="flex items-center space-x-2">
                            @php $inputId = 'qty-' . $product->id; @endphp
                            <button type="button"
                                    class="qty-adjust bg-gray-200 hover:bg-gray-300 text-gray-700 w-8 h-8 rounded-full flex items-center justify-center transition font-bold"
                                    data-target="{{ $inputId }}"
                                    data-delta="-0.5"
                                    aria-label="Diminuer la quantité">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <input type="number"
                                   id="{{ $inputId }}"
                                   name="quantity"
                                   value="0.5"
                                   min="0.5"
                                   step="0.5"
                                   max="{{ $product->stock_kg }}"
                                   class="w-20 text-center border border-gray-300 rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-[#5BA3D0]"
                                   aria-label="Quantité en kilogrammes">
                            <button type="button"
                                    class="qty-adjust bg-gray-200 hover:bg-gray-300 text-gray-700 w-8 h-8 rounded-full flex items-center justify-center transition font-bold"
                                    data-target="{{ $inputId }}"
                                    data-delta="0.5"
                                    aria-label="Augmenter la quantité">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <button type="button"
                            class="add-to-cart-btn w-full bg-[#5BA3D0] hover:bg-[#4A8FBD] text-white font-bold py-2.5 px-4 rounded-lg transition flex items-center justify-center space-x-2"
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-price="{{ $product->effective_price_per_kg }}"
                            data-quantity-input="{{ $inputId }}"
                            aria-label="Ajouter au panier">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Ajouter au panier</span>
                    </button>
                </div>
            @endif
        </div>
</article>
@extends('layouts.app')

@section('title', $product->name . ' - Poissonnerie Al Maktoum')

@section('description', $product->short_description ?? 'Poissonnerie Al Maktoum - Produits frais et sélection rigoureuse.')

@section('content')
@php
    $price = number_format((float) $product->effective_price_per_kg, 0, ',', ' ');
    $stock = number_format((float) $product->stock_kg, 2, ',', ' ');
    $description = $product->description ?: ($product->short_description ?? 'Produit frais sélectionné par la Poissonnerie Al Maktoum.');
@endphp

<!-- Breadcrumb -->
<nav class="bg-white border-b">
  <div class="container mx-auto px-4 py-3">
    <ol class="flex items-center space-x-2 text-sm text-gray-600">
      <li><a href="{{ route('home') }}" class="hover:text-[#0D2E45]">Accueil</a></li>
      <li><i class="fas fa-chevron-right text-xs"></i></li>
      <li><a href="{{ route('catalogue') }}" class="hover:text-[#0D2E45]">Catalogue</a></li>
      @if ($product->category)
        <li><i class="fas fa-chevron-right text-xs"></i></li>
        <li><a href="{{ route('catalogue', ['category' => $product->category->slug]) }}" class="hover:text-[#0D2E45]">{{ $product->category->name }}</a></li>
      @endif
      <li><i class="fas fa-chevron-right text-xs"></i></li>
      <li class="text-gray-800 font-medium">{{ $product->name }}</li>
    </ol>
  </div>
</nav>

<div class="container mx-auto px-4 py-8">
  <div class="grid lg:grid-cols-2 gap-8">
    <!-- Product Image -->
    <div class="bg-white rounded-lg shadow-md p-6" x-data="productGallery({{ json_encode($product->gallery) }})">
      <div class="relative w-full aspect-[4/3] md:aspect-[3/2] overflow-hidden rounded-xl bg-gray-100">
        <template x-for="(item, index) in gallery" :key="item.url">
          <img
            x-show="currentIndex === index"
            x-transition:enter="transition-opacity duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            :src="item.url"
            :alt="item.alt"
            class="absolute inset-0 w-full h-full object-cover"
            loading="lazy"
            x-on:error="this.src='{{ asset('assets/images/logo-al-maktoum.svg') }}'"
          >
        </template>

        <button type="button" class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 rounded-full w-10 h-10 flex items-center justify-center shadow" @click="prev" x-show="gallery.length > 1">
          <i class="fas fa-chevron-left"></i>
        </button>
        <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 rounded-full w-10 h-10 flex items-center justify-center shadow" @click="next" x-show="gallery.length > 1">
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>

      <div class="mt-4 grid grid-cols-4 gap-3" x-show="gallery.length > 1">
        <template x-for="(item, index) in gallery" :key="`thumb-${item.url}`">
          <button type="button" class="border-2 rounded-lg overflow-hidden focus:outline-none focus:ring-2 focus:ring-[#0D2E45]"
                  :class="currentIndex === index ? 'border-[#0D2E45]' : 'border-transparent hover:border-[#0D2E45]/40'"
                  @click="goTo(index)">
            <img :src="item.url" :alt="item.alt"
                 class="w-full h-20 object-cover"
                 x-on:error="$event.target.src='{{ asset('assets/images/logo-al-maktoum.svg') }}'"
            >
          </button>
        </template>
      </div>
    </div>

    <!-- Product Info -->
    <div class="bg-white rounded-lg shadow-md p-6 flex flex-col gap-6">
      <div class="flex flex-wrap items-center gap-2">
        @if ($product->is_fresh_today)
          <span class="bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Frais du jour</span>
        @endif
        @if ($product->category)
          <span class="bg-[#0D2E45] text-white text-xs font-bold px-2 py-1 rounded">{{ $product->category->name }}</span>
        @endif
      </div>

      <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
        <p class="text-gray-600">{{ $product->short_description ?? 'Produit frais sélectionné avec soin.' }}</p>
      </div>

      <div>
        <div class="text-4xl font-bold text-[#0D2E45] mb-2">{{ $price }} F CFA / kg</div>
        <div class="text-sm text-gray-600">Stock disponible : {{ $stock }} kg</div>
      </div>

      <div class="border-t pt-6 space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Quantité (kg)</label>
                      <div class="flex items-center space-x-2">
                        <button type="button" class="qty-adjust bg-gray-200 hover:bg-gray-300 text-gray-700 w-10 h-10 rounded-full flex items-center justify-center" data-target="product-qty" data-delta="-0.5">
                          <i class="fas fa-minus text-xs"></i>
                        </button>
                        <input type="number" id="product-qty" name="quantity" value="1.0" min="0.5" step="0.5" max="{{ $product->stock_kg }}" class="w-24 text-center border border-gray-300 rounded px-4 py-2">
                        <button type="button" class="qty-adjust bg-gray-200 hover:bg-gray-300 text-gray-700 w-10 h-10 rounded-full flex items-center justify-center" data-target="product-qty" data-delta="0.5">
                          <i class="fas fa-plus text-xs"></i>
                        </button>
                      </div>
                    </div>
          
                    <button
                      type="button"
                      class="add-to-cart-btn w-full bg-[#5BA3D0] hover:bg-[#4A8FBD] text-white font-bold py-4 px-6 rounded-lg transition flex items-center justify-center gap-2"
                      data-product-id="{{ $product->id }}"
                      data-product-name="{{ $product->name }}"
                      data-price="{{ $product->effective_price_per_kg }}"
                      data-stock="{{ $product->stock_kg }}"
                      data-product-url="{{ route('products.show', $product->slug) }}"
                      data-quantity-input="product-qty"
                    >          <i class="fas fa-shopping-cart"></i>
          <span>Ajouter au panier</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Product Details -->
  <div class="mt-8 bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Description</h2>
    <div class="prose max-w-none text-gray-700">
      {!! nl2br(e($description)) !!}
    </div>
  </div>

  @if ($relatedProducts->isNotEmpty())
    <div class="mt-12">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Produits similaires</h2>
        <a href="{{ route('catalogue', ['category' => $product->category?->slug]) }}" class="text-sm font-medium text-[#0D2E45] hover:underline">Voir toute la catégorie</a>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($relatedProducts as $related)
          <x-product-card :product="$related" :show-add-to-cart="false" :compact="true" />
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('alpine:init', () => {
      window.productGallery = function (items) {
        return {
          gallery: Array.isArray(items) && items.length ? items : [{
            url: '{{ asset('assets/images/logo-al-maktoum.svg') }}',
            alt: 'Image indisponible',
          }],
          currentIndex: 0,
          get currentItem() {
            return this.gallery[this.currentIndex] ?? this.gallery[0];
          },
          goTo(index) {
            if (! this.gallery.length) return;
            this.currentIndex = Math.max(0, Math.min(index, this.gallery.length - 1));
          },
          next() {
            if (! this.gallery.length) return;
            this.currentIndex = (this.currentIndex + 1) % this.gallery.length;
          },
          prev() {
            if (! this.gallery.length) return;
            this.currentIndex = (this.currentIndex - 1 + this.gallery.length) % this.gallery.length;
          },
        };
      };
    });
  </script>
@endpush

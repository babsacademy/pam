@extends('layouts.app')

@section('title', 'Poissonnerie Al Maktoum - L\'expérience et la qualité font la différence')

@section('description', 'Poissonnerie Al Maktoum - Poissons et fruits de mer frais. Contactez-nous au 78 454 43 43 ou 78 454 42 42. Livraison rapide.')

@section('keywords', 'poissonnerie, al maktoum, poisson frais, fruits de mer, mauritanie, thiof, dorade, crevettes, bar, sole')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#0D2E45] to-[#5BA3D0] text-white py-12 md:py-20">
  <div class="container mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <!-- Left: Content -->
      <div class="space-y-6 animate-slide-up">
        <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold leading-tight">
          Poissons Frais du Jour
          <span class="block text-[#FFD700] mt-2">Poissonnerie Al Maktoum</span>
        </h1>
        
        <p class="text-lg md:text-xl text-gray-100">
          L'expérience et la qualité font la différence. Produits frais, service de qualité.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 pt-4">
          <a 
            href="{{ route('catalogue', ['fresh' => 1]) }}" 
            class="bg-white text-[#0D2E45] hover:bg-gray-100 font-bold py-3 px-6 md:py-4 md:px-8 rounded-lg transition text-center shadow-lg flex items-center justify-center space-x-2"
          >
            <i class="fas fa-fish text-xl"></i>
            <span>Commander Frais du Jour</span>
          </a>
          
          <a 
            href="{{ route('catalogue') }}" 
            class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-[#0D2E45] font-bold py-3 px-6 md:py-4 md:px-8 rounded-lg transition text-center flex items-center justify-center space-x-2"
          >
            <i class="fas fa-list"></i>
            <span>Voir le Catalogue</span>
          </a>
        </div>

        <!-- Trust indicators -->
        <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/30">
          <div class="text-center">
            <div class="text-3xl font-bold">100%</div>
            <div class="text-sm text-gray-200">Frais</div>
          </div>
          <div class="text-center">
            <div class="text-3xl font-bold">1h</div>
            <div class="text-sm text-gray-200">Préparation</div>
          </div>
          <div class="text-center">
            <div class="text-3xl font-bold">7j/7</div>
            <div class="text-sm text-gray-200">Disponible</div>
          </div>
        </div>
      </div>

      <!-- Right: Visual capsule -->
      <div class="hidden md:block">
        <div class="relative max-w-md mx-auto">
          <div class="absolute -inset-5 bg-gradient-to-br from-white/20 via-transparent to-[#FFD700]/20 rounded-[40px] blur-2xl"></div>

          <div class="relative rounded-[32px] overflow-hidden shadow-2xl ring-1 ring-white/10 bg-gradient-to-br from-white/20 via-white/10 to-white/5 backdrop-blur-xl">
            <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-[#FFD700]/40 blur-2xl"></div>
            <div class="absolute -bottom-12 -left-10 w-48 h-48 rounded-full bg-[#0D2E45]/40 blur-3xl"></div>

            <div class="relative px-8 py-10 space-y-6 text-[#0D2E45]">
              <div class="inline-flex items-center gap-2 bg-white/80 text-[#0D2E45] rounded-full px-4 py-1 text-xs font-semibold uppercase tracking-widest shadow">
                <span class="w-6 h-6 rounded-full bg-[#0D2E45] text-white flex items-center justify-center text-xs">
                  <i class="fas fa-fish"></i>
                </span>
                Frais du quai de Yoff
              </div>

              <h3 class="text-2xl font-bold leading-tight">
                Livraison express &amp; préparation sur mesure
              </h3>

              <p class="text-sm text-[#0D2E45]/80 leading-relaxed">
                Sélection, nettoyage et conditionnement réalisés par notre équipe. Vos poissons arrivent prêts à cuisiner.
              </p>

              <div class="grid grid-cols-2 gap-4 text-sm font-semibold">
                <div class="rounded-xl border border-[#0D2E45]/10 bg-white/70 px-4 py-3 shadow-sm">
                  <p class="text-3xl font-black text-[#0D2E45]">1h</p>
                  <p class="text-xs uppercase tracking-wide text-[#0D2E45]/60">Préparation moyenne</p>
                </div>
                <div class="rounded-xl border border-[#0D2E45]/10 bg-white/70 px-4 py-3 shadow-sm">
                  <p class="text-3xl font-black text-[#0D2E45]">12 km</p>
                  <p class="text-xs uppercase tracking-wide text-[#0D2E45]/60">Zone livraison</p>
                </div>

                <div class="rounded-xl border border-[#0D2E45]/10 bg-white/70 px-4 py-3 shadow-sm col-span-2">
                  <p class="text-xs uppercase tracking-wide text-[#0D2E45]/60">Engagement qualité</p>
                  <p class="mt-1 text-sm font-medium">
                    Traçabilité garantie, chaîne du froid respectée et emballages recyclables.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Prix du jour - Carousel -->
<section class="py-12 bg-white">
  <div class="container mx-auto px-4">
    <div class="text-center mb-8">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">
        <i class="fas fa-star text-yellow-500 mr-2"></i>
        Prix du Jour
      </h2>
      <p class="text-gray-600">Nos meilleures offres fraîchement arrivées</p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
      @forelse ($dailyHighlights as $product)
        <article class="group relative bg-white/95 backdrop-blur rounded-2xl shadow-lg overflow-hidden border border-white/40 hover:shadow-xl transition">
          <a href="{{ route('products.show', $product) }}" class="flex flex-col h-full">
            <figure class="relative aspect-[4/3] overflow-hidden bg-gray-100">
              <img
                src="{{ $product->image_url }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                loading="lazy"
                onerror="this.onerror=null; this.src='{{ asset('assets/images/placeholder-product.svg') }}';"
              >
              @if ($product->is_fresh_today)
                <span class="absolute top-3 left-3 bg-yellow-400 text-gray-900 text-xs font-bold px-2 py-1 rounded-md shadow">Frais du jour</span>
              @endif
            </figure>

            <div class="p-5 flex flex-col gap-4 flex-1">
              <div class="space-y-1">
                <h3 class="text-lg font-semibold text-gray-900 line-clamp-2">{{ $product->name }}</h3>
                @if ($product->category)
                  <p class="text-xs uppercase tracking-wide text-[#0D2E45]/70 font-semibold">{{ $product->category->name }}</p>
                @endif
              </div>

              <div class="flex items-baseline justify-between">
                <div>
                  <span class="text-2xl font-bold text-[#0D2E45]">{{ number_format($product->effective_price_per_kg, 0, ',', ' ') }}</span>
                  <span class="text-sm text-gray-500 ml-1">F CFA / kg</span>
                </div>
                <span class="text-xs text-gray-500 flex items-center gap-1">
                  <i class="fas fa-box"></i>
                  {{ number_format($product->stock_kg, 1, ',', ' ') }} kg
                </span>
              </div>

              <div class="mt-auto flex items-center justify-between text-sm text-[#0D2E45]/80">
                <span class="font-medium flex items-center gap-2">
                  <i class="fas fa-fish"></i>
                  Qualité premium
                </span>
                <span class="inline-flex items-center gap-1 font-semibold">Voir <i class="fas fa-arrow-right text-xs"></i></span>
              </div>
            </div>
          </a>
        </article>
      @empty
        <div class="bg-white text-gray-600 rounded-lg p-6 shadow">
          <h3 class="font-semibold text-lg mb-2">Pas encore de produits frais</h3>
          <p class="text-sm">Revenez demain pour découvrir nos arrivages du jour.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

<!-- Categories -->
<section class="py-12 bg-gray-100">
  <div class="container mx-auto px-4">
    <div class="text-center mb-8">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Nos Catégories</h2>
      <p class="text-gray-600">Explorez notre sélection par type de produit</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @forelse ($categories as $category)
        <a 
          href="{{ route('catalogue', ['category' => $category->slug]) }}" 
          class="group bg-white rounded-lg shadow-md hover:shadow-xl transition overflow-hidden"
        >
          <div class="aspect-[16/9] bg-gradient-to-br from-[#0D2E45] to-[#5BA3D0] relative overflow-hidden">
            <div class="absolute inset-0 flex items-center justify-center text-white text-6xl group-hover:scale-110 transition-transform">
              {{ $category->icon ?: '🐟' }}
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-[#0D2E45] transition">
              {{ $category->name }}
            </h3>
            @if ($category->description)
              <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                {{ $category->description }}
              </p>
            @endif
            <div class="flex items-center text-[#0D2E45] font-medium text-sm">
              <span>{{ $category->products_count }} produit{{ $category->products_count > 1 ? 's' : '' }}</span>
              <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
            </div>
          </div>
        </a>
      @empty
        <div class="col-span-full bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
          <i class="fas fa-box-open text-4xl mb-2"></i>
          <p>Aucune catégorie disponible pour le moment.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

<!-- Featured Products -->
<section class="py-12 bg-white">
  <div class="container mx-auto px-4">
    <div class="text-center mb-8">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Produits en Vedette</h2>
      <p class="text-gray-600">Nos meilleurs produits du moment</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="featured-products">
      @forelse ($featuredProducts as $product)
        <x-product-card :product="$product" />
      @empty
        <div class="col-span-full bg-gray-100 rounded-lg p-8 text-center text-gray-500">
          <i class="fas fa-hourglass-half text-4xl mb-3"></i>
          <p class="font-medium">Les produits arrivent bientôt.</p>
        </div>
      @endforelse
    </div>

    <!-- View all button -->
    <div class="text-center mt-8">
      <a 
        href="{{ route('catalogue') }}" 
        class="inline-block bg-[#0D2E45] hover:bg-[#081A28] text-white font-bold py-3 px-6 md:px-8 rounded-lg transition"
      >
        Voir tous les produits
        <i class="fas fa-arrow-right ml-2"></i>
      </a>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="py-12 bg-gradient-to-r from-[#0D2E45] to-[#5BA3D0] text-white">
  <div class="container mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="text-2xl md:text-3xl font-bold mb-3">Pourquoi Nous Choisir ?</h2>
      <p class="text-gray-100">Votre satisfaction est notre priorité</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
      <!-- Feature 1 -->
      <div class="text-center">
        <div class="bg-white/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-fish text-4xl"></i>
        </div>
        <h3 class="font-bold text-lg mb-2">100% Frais</h3>
        <p class="text-sm text-gray-100">Produits arrivés le jour même du quai de pêche</p>
      </div>

      <!-- Feature 2 -->
      <div class="text-center">
        <div class="bg-white/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-truck text-4xl"></i>
        </div>
        <h3 class="font-bold text-lg mb-2">Livraison Rapide</h3>
        <p class="text-sm text-gray-100">Retrait sur place ou livraison à domicile</p>
      </div>

      <!-- Feature 3 -->
      <div class="text-center">
        <div class="bg-white/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-tag text-4xl"></i>
        </div>
        <h3 class="font-bold text-lg mb-2">Prix du Marché</h3>
        <p class="text-sm text-gray-100">Tarifs compétitifs, transparents et équitables</p>
      </div>

      <!-- Feature 4 -->
      <div class="text-center">
        <div class="bg-white/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-shield-alt text-4xl"></i>
        </div>
        <h3 class="font-bold text-lg mb-2">Qualité Garantie</h3>
        <p class="text-sm text-gray-100">Respect des normes d'hygiène et traçabilité</p>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  // Update cart badge on page load
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof CartManager !== 'undefined') {
      CartManager.updateCartBadge();
    }
  });
</script>
@endpush

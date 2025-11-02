@extends('layouts.app')

@section('title', 'Catalogue Produits - Poissonnerie Al Maktoum')

@section('description', 'Consultez notre catalogue complet de poissons et fruits de mer frais. Poissonnerie Al Maktoum - L\'expérience et la qualité font la différence.')

@section('keywords', 'catalogue, produits, poisson frais, thiof, dorade, crevettes, fruits de mer')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-white border-b">
  <div class="container mx-auto px-4 py-3">
    <ol class="flex items-center space-x-2 text-sm text-gray-600">
      <li><a href="/" class="hover:text-[#0D2E45]">Accueil</a></li>
      <li><i class="fas fa-chevron-right text-xs"></i></li>
      <li class="text-gray-800 font-medium">Catalogue</li>
    </ol>
  </div>
</nav>

<!-- Main Content -->
<div class="container mx-auto px-4 py-8">
  <div class="flex flex-col lg:flex-row gap-8">
    <aside class="lg:w-72 flex-shrink-0">
      <form method="GET" action="{{ route('catalogue') }}" class="bg-white rounded-lg shadow-md p-6 sticky top-24 space-y-6">
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-bold text-gray-800 flex items-center">
            <i class="fas fa-filter mr-2 text-[#0D2E45]"></i>
            Filtres
          </h2>
          @if ($selectedCategories->isNotEmpty() || $selectedFresh || $sort)
            <a href="{{ route('catalogue') }}" class="text-xs text-[#0D2E45] hover:underline">Réinitialiser</a>
          @endif
        </div>

        <div class="space-y-6">
          <div>
            <h3 class="font-bold text-gray-700 mb-3 pb-2 border-b">
              <i class="fas fa-layer-group mr-2"></i>Catégories
            </h3>
            <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
              @foreach ($categories as $category)
                <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded">
                  <input type="checkbox"
                         name="category[]"
                         value="{{ $category->slug }}"
                         class="w-4 h-4 text-[#0D2E45] rounded"
                         @checked($selectedCategories->contains($category->slug))>
                  <span class="ml-3 text-sm text-gray-700 flex-1">
                    {{ $category->name }}
                  </span>
                  <span class="text-xs text-gray-500">
                    ({{ $category->products_count }})
                  </span>
                </label>
              @endforeach
            </div>
          </div>

          <div>
            <h3 class="font-bold text-gray-700 mb-3 pb-2 border-b">
              <i class="fas fa-star mr-2"></i>Fraîcheur
            </h3>
            <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded">
              <input type="checkbox"
                     name="fresh"
                     value="1"
                     class="w-4 h-4 text-[#0D2E45] rounded"
                     @checked($selectedFresh)>
              <span class="ml-3 text-sm text-gray-700">Frais du jour uniquement</span>
            </label>
          </div>

          <!-- Ajout du champ de tri caché -->
          @if ($sort)
            <input type="hidden" name="sort" value="{{ $sort }}">
          @endif

          <div class="space-y-3 border-t pt-4">
            <button type="submit" class="w-full bg-[#0D2E45] hover:bg-[#081A28] text-white font-semibold py-2.5 rounded-lg transition flex items-center justify-center space-x-2">
              <i class="fas fa-check"></i><span>Appliquer les filtres</span>
            </button>
          </div>
        </div>
      </form>
    </aside>

    <main class="flex-1 space-y-6">
      <div class="bg-white rounded-lg shadow-md p-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-center flex-wrap gap-2">
            <h1 class="text-xl font-bold text-gray-800">Nos Produits</h1>
            <span class="bg-[#0D2E45] text-white text-sm font-semibold px-3 py-1 rounded-full">
              {{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }}
            </span>
          </div>

          <div class="flex items-center gap-3">
            <label for="sort" class="text-sm text-gray-600">Trier par</label>
            <form method="GET" action="{{ route('catalogue') }}" class="inline">
              @foreach ($selectedCategories as $categorySlug)
                <input type="hidden" name="category[]" value="{{ $categorySlug }}">
              @endforeach
              @if ($selectedFresh)
                <input type="hidden" name="fresh" value="1">
              @endif
              <select id="sort" name="sort" class="form-select text-sm border-gray-300 rounded-lg" onchange="this.form.submit()">
                <option value="" @selected($sort === null)>Recommandés</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Prix croissant</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Prix décroissant</option>
              </select>
            </form>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse ($products as $product)
          <x-product-card :product="$product" :show-add-to-cart="true" />
        @empty
          <div class="col-span-full bg-white rounded-lg shadow-md p-8 text-center text-gray-500">
            <i class="fas fa-box-open text-4xl mb-3"></i>
            <p class="font-medium">Aucun produit ne correspond à vos filtres pour le moment.</p>
            <p class="text-sm mt-2">Modifiez vos filtres ou consultez une autre catégorie.</p>
          </div>
        @endforelse
      </div>

      <div class="bg-white rounded-lg shadow p-4">
        {{ $products->withQueryString()->links() }}
      </div>
    </main>
  </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Mon Panier - Poissonnerie Al Maktoum')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-white border-b">
  <div class="container mx-auto px-4 py-3">
    <ol class="flex items-center space-x-2 text-sm text-gray-600">
      <li><a href="/" class="hover:text-[#0D2E45]">Accueil</a></li>
      <li><i class="fas fa-chevron-right text-xs"></i></li>
      <li class="text-gray-800 font-medium">Mon panier</li>
    </ol>
  </div>
</nav>

<div class="container mx-auto px-4 py-8">
  <h1 class="text-3xl font-bold text-gray-800 mb-8">
    <i class="fas fa-shopping-cart text-[#5BA3D0] mr-3"></i>Mon Panier
  </h1>

  <div class="grid lg:grid-cols-3 gap-8">
    <!-- Cart Items -->
    <div class="lg:col-span-2 space-y-4">
      <div id="cart-items-container" class="space-y-4"></div>
      
      <div class="pt-4">
        <a href="/catalogue" class="inline-flex items-center text-[#0D2E45] hover:text-[#081A28] font-medium transition">
          <i class="fas fa-arrow-left mr-2"></i>Continuer mes achats
        </a>
      </div>
    </div>

    <!-- Order Summary -->
    <div class="lg:col-span-1">
      <div id="cart-summary" class="bg-white rounded-lg shadow-md p-6 sticky top-24 space-y-4">
        <h2 class="text-xl font-bold text-gray-800 border-b pb-3">Résumé de la commande</h2>
        
        <div class="space-y-3 border-b pb-4">
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Articles:</span>
            <span class="font-medium text-gray-800" id="cart-items-count">0</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Poids total:</span>
            <span class="font-medium text-gray-800" id="cart-total-weight">0 kg</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Sous-total:</span>
            <span class="font-medium text-gray-800" id="cart-subtotal">0 F CFA</span>
          </div>
        </div>

        <div class="flex justify-between items-baseline pt-2">
          <span class="text-lg font-bold text-gray-800">Total:</span>
          <div class="text-right">
            <div class="text-3xl font-bold text-[#0D2E45]" id="cart-total">0</div>
            <div class="text-sm text-gray-600">F CFA</div>
          </div>
        </div>

        <button id="checkout-button" type="button" onclick="window.location.href='/checkout'" class="w-full bg-[#5BA3D0] hover:bg-[#4A8FBD] text-white font-bold py-4 px-6 rounded-lg transition shadow-lg disabled:bg-gray-300 disabled:cursor-not-allowed">
          <span>Passer la commande</span>
          <i class="fas fa-arrow-right ml-2"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Template pour un article vide -->
<template id="empty-cart-template">
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
        <h2 class="text-2xl font-bold text-gray-800 mb-3">Votre panier est vide</h2>
        <p class="text-gray-600 mb-6">Découvrez nos produits frais du jour !</p>
        <a href="/catalogue" class="inline-block bg-[#0D2E45] hover:bg-[#081A28] text-white font-bold py-3 px-8 rounded-lg transition">
            Voir le catalogue
        </a>
    </div>
</template>

<!-- Template pour un article du panier -->
<template id="cart-item-template">
    <div class="cart-item bg-white rounded-lg shadow-md p-4 grid grid-cols-12 gap-4 items-center">
        <div class="col-span-12 sm:col-span-5">
            <h3 class="text-lg font-bold text-gray-800 product-name"></h3>
            <div class="text-sm text-gray-600 product-price mt-1"></div>
        </div>
        <div class="col-span-6 sm:col-span-3 flex items-center justify-center gap-2 bg-gray-50 rounded-lg p-2">
            <button type="button" class="cart-qty-adjust text-white w-8 h-8 rounded-full flex items-center justify-center transition font-bold text-sm bg-[#5BA3D0] hover:bg-[#4A8FBD]" data-delta="-0.5">
                <i class="fas fa-minus text-xs"></i>
            </button>
            <input type="number" class="cart-item-qty-input w-16 text-center border-0 bg-white rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-[#5BA3D0] font-bold" min="0.5" step="0.5">
            <button type="button" class="cart-qty-adjust text-white w-8 h-8 rounded-full flex items-center justify-center transition font-bold text-sm bg-[#5BA3D0] hover:bg-[#4A8FBD]" data-delta="0.5">
                <i class="fas fa-plus text-xs"></i>
            </button>
        </div>
        <div class="col-span-4 sm:col-span-3 text-right">
            <div class="text-xl font-bold text-[#0D2E45] line-total"></div>
        </div>
        <div class="col-span-2 sm:col-span-1 flex justify-end">
            <button type="button" class="cart-item-remove text-red-500 hover:text-red-700 hover:bg-red-50 transition rounded-lg p-2 w-10 h-10 flex items-center justify-center">
                <i class="fas fa-trash text-lg"></i>
            </button>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
function renderCartPage() {
    const container = document.getElementById('cart-items-container');
    const summaryContainer = document.getElementById('cart-summary');
    if (!container || !summaryContainer) return;

    const cart = CartManager.getCart();
    const totals = CartManager.getTotals();

    // Vider le conteneur
    container.innerHTML = '';

    // Afficher le message si le panier est vide
    if (cart.length === 0) {
        const emptyTemplate = document.getElementById('empty-cart-template');
        container.appendChild(emptyTemplate.content.cloneNode(true));
    } else {
        const itemTemplate = document.getElementById('cart-item-template');
        cart.forEach(item => {
            const clone = itemTemplate.content.cloneNode(true);
            const wrapper = clone.querySelector('.cart-item');
            
            clone.querySelector('.product-name').textContent = item.name;
            clone.querySelector('.product-price').textContent = `${new Intl.NumberFormat('fr-FR').format(item.price_per_kg)} F CFA / kg`;
            clone.querySelector('.line-total').textContent = `${new Intl.NumberFormat('fr-FR').format(item.price_per_kg * item.quantity_kg)} F CFA`;

            const qtyInput = clone.querySelector('.cart-item-qty-input');
            qtyInput.value = item.quantity_kg.toFixed(2);
            qtyInput.dataset.productId = item.product_id;
            qtyInput.max = item.stock_kg;

            clone.querySelector('.cart-item-remove').dataset.productId = item.product_id;
            clone.querySelectorAll('.cart-qty-adjust').forEach(btn => btn.dataset.productId = item.product_id);

            container.appendChild(clone);
        });
    }

    // Mettre à jour le résumé
    summaryContainer.querySelector('#cart-items-count').textContent = totals.count;
    summaryContainer.querySelector('#cart-total-weight').textContent = `${totals.weight.toFixed(2)} kg`;
    summaryContainer.querySelector('#cart-subtotal').textContent = `${new Intl.NumberFormat('fr-FR').format(totals.subtotal)} F CFA`;
    summaryContainer.querySelector('#cart-total').textContent = new Intl.NumberFormat('fr-FR').format(totals.subtotal);

    // Activer/Désactiver le bouton de commande
    const checkoutButton = summaryContainer.querySelector('#checkout-button');
    checkoutButton.disabled = totals.count === 0;
}

// Premier rendu au chargement de la page
document.addEventListener('DOMContentLoaded', renderCartPage);
</script>
@endpush
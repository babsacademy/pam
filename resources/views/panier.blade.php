@extends('layouts.app')

@section('title', 'Mon Panier - Poissonnerie Al Maktoum')

@section('description', 'Consultez votre panier et finalisez votre commande de produits frais.')

@section('keywords', 'panier, commande, produits frais')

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
      <div id="cart-items-container" class="space-y-4">
        <div class="hidden bg-white rounded-lg shadow-md p-12 text-center" id="empty-cart-message">
          <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
          <h2 class="text-2xl font-bold text-gray-800 mb-3">Votre panier est vide</h2>
          <p class="text-gray-600 mb-6">Découvrez nos produits frais du jour !</p>
          <a href="/catalogue" class="inline-block bg-[#0D2E45] hover:bg-[#081A28] text-white font-bold py-3 px-8 rounded-lg transition">
            Voir le catalogue
          </a>
        </div>
        <template id="cart-item-template">
          <div class="cart-item bg-white rounded-lg shadow-md p-4 grid grid-cols-12 gap-4 items-center" data-product-id="">
            <!-- Product Info -->
            <div class="col-span-12 sm:col-span-5">
              <div class="flex items-start justify-between gap-3">
                <div class="flex-1">
                  <h3 class="text-lg font-bold text-gray-800 product-name"></h3>
                  <div class="text-sm text-gray-600 product-price mt-1"></div>
                  <div class="text-xs text-gray-500 mt-2">Ajouté <span class="added-at"></span></div>
                </div>
              </div>
            </div>

            <!-- Quantity Controls -->
            <div class="col-span-6 sm:col-span-3 flex items-center justify-center gap-2 bg-gray-50 rounded-lg p-2">
              <button type="button" class="qty-decrease bg-[#5BA3D0] hover:bg-[#4A8FBD] text-white w-8 h-8 rounded-full flex items-center justify-center transition font-bold text-sm" aria-label="Diminuer la quantité">
                <i class="fas fa-minus text-xs"></i>
              </button>
              <input type="number" class="quantity-input w-16 text-center border-0 bg-white rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-[#5BA3D0] font-bold" min="1" step="1">
              <button type="button" class="qty-increase bg-[#5BA3D0] hover:bg-[#4A8FBD] text-white w-8 h-8 rounded-full flex items-center justify-center transition font-bold text-sm" aria-label="Augmenter la quantité">
                <i class="fas fa-plus text-xs"></i>
              </button>
            </div>

            <!-- Total -->
            <div class="col-span-4 sm:col-span-3 text-right">
              <div class="text-xs text-gray-500 uppercase tracking-wide">Total</div>
              <div class="text-xl font-bold text-[#0D2E45] line-total"></div>
              <div class="text-xs text-gray-500 mt-1">Poids: <span class="line-weight"></span> kg</div>
            </div>

            <!-- Remove Button -->
            <div class="col-span-2 sm:col-span-1 flex justify-end">
              <button type="button" class="remove-item text-red-500 hover:text-red-700 hover:bg-red-50 transition rounded-lg p-2 w-10 h-10 flex items-center justify-center" aria-label="Retirer l'article">
                <i class="fas fa-trash text-lg"></i>
              </button>
            </div>
          </div>
        </template>
      </div>
      
      <div class="pt-4">
        <a href="/catalogue" class="inline-flex items-center text-[#0D2E45] hover:text-[#081A28] font-medium transition">
          <i class="fas fa-arrow-left mr-2"></i>Continuer mes achats
        </a>
      </div>
    </div>

    <!-- Order Summary -->
    <div class="lg:col-span-1">
      <div class="bg-white rounded-lg shadow-md p-6 sticky top-24 space-y-4">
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
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Livraison:</span>
            <span class="font-medium text-gray-800">À calculer</span>
          </div>
        </div>

        <div class="flex justify-between items-baseline pt-2">
          <span class="text-lg font-bold text-gray-800">Total:</span>
          <div class="text-right">
            <div class="text-3xl font-bold text-[#0D2E45]" id="cart-total">0</div>
            <div class="text-sm text-gray-600">F CFA</div>
          </div>
        </div>

        <button type="button" onclick="window.location.href='/checkout'" class="w-full bg-[#5BA3D0] hover:bg-[#4A8FBD] text-white font-bold py-4 px-6 rounded-lg transition shadow-lg">
          <span>Passer la commande</span>
          <i class="fas fa-arrow-right ml-2"></i>
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const container = document.getElementById('cart-items-container');
  const emptyMessage = document.getElementById('empty-cart-message');
  const template = document.getElementById('cart-item-template');
  const subtotalEl = document.getElementById('cart-subtotal');
  const totalEl = document.getElementById('cart-total');
  const countEl = document.getElementById('cart-items-count');
  const weightEl = document.getElementById('cart-total-weight');

  function formatCurrency(amount) {
    return new Intl.NumberFormat('fr-FR').format(Number(amount).toFixed(0)) + ' F CFA';
  }

  function formatWeight(amount) {
    return Math.round(amount) + ' kg';
  }

  function formatDate(timestamp) {
    return new Intl.DateTimeFormat('fr-FR', { dateStyle: 'short', timeStyle: 'short' }).format(new Date(timestamp));
  }

  function renderCart() {
    if (typeof CartManager === 'undefined') {
      return;
    }

    const cart = CartManager.getCart();

    container.querySelectorAll('.cart-item').forEach(el => el.remove());

    if (cart.length === 0) {
      emptyMessage.classList.remove('hidden');
      container.appendChild(emptyMessage);
    } else {
      emptyMessage.classList.add('hidden');

      cart.forEach(item => {
        const clone = template.content.cloneNode(true);
        const wrapper = clone.querySelector('.cart-item');
        wrapper.dataset.productId = item.product_id;

        clone.querySelector('.product-name').textContent = item.name;
        clone.querySelector('.product-price').textContent = formatCurrency(item.price_per_kg) + ' / kg';
        clone.querySelector('.line-total').textContent = formatCurrency(item.total);
        clone.querySelector('.added-at').textContent = formatDate(item.added_at);

        const quantityInput = clone.querySelector('.quantity-input');
        quantityInput.value = Math.round(item.quantity_kg);
        quantityInput.dataset.productId = item.product_id;

        const decreaseBtn = clone.querySelector('.qty-decrease');
        const increaseBtn = clone.querySelector('.qty-increase');
        decreaseBtn.dataset.productId = item.product_id;
        increaseBtn.dataset.productId = item.product_id;

        const removeBtn = clone.querySelector('.remove-item');
        removeBtn.dataset.productId = item.product_id;

        container.appendChild(clone);
      });
    }

    const totals = CartManager.getCartTotals();
    subtotalEl.textContent = formatCurrency(totals.subtotal);
    totalEl.textContent = formatCurrency(totals.subtotal);
    countEl.textContent = totals.items_count;
    weightEl.textContent = formatWeight(totals.total_weight);
  }

  document.addEventListener('click', (event) => {
    if (typeof CartManager === 'undefined') {
      return;
    }

    const removeBtn = event.target.closest('.remove-item');
    if (removeBtn) {
      const productId = removeBtn.dataset.productId;
      CartManager.removeItem(productId);
      renderCart();
      return;
    }

    const decreaseBtn = event.target.closest('.qty-decrease');
    if (decreaseBtn) {
      const productId = decreaseBtn.dataset.productId;
      const input = container.querySelector(`.quantity-input[data-product-id="${productId}"]`);
      if (!input) return;
      const current = parseInt(input.value) || 1;
      const next = Math.max(1, current - 1);
      input.value = next;
      CartManager.updateQuantity(productId, next);
      renderCart();
      return;
    }

    const increaseBtn = event.target.closest('.qty-increase');
    if (increaseBtn) {
      const productId = increaseBtn.dataset.productId;
      const input = container.querySelector(`.quantity-input[data-product-id="${productId}"]`);
      if (!input) return;
      const current = parseInt(input.value) || 1;
      const next = current + 1;
      input.value = next;
      CartManager.updateQuantity(productId, next);
      renderCart();
    }
  });

  container.addEventListener('change', (event) => {
    if (typeof CartManager === 'undefined') {
      return;
    }

    const input = event.target.closest('.quantity-input');
    if (!input) {
      return;
    }

    const productId = input.dataset.productId;
    const value = parseInt(input.value) || 1;
    CartManager.updateQuantity(productId, value);
    renderCart();
  });

  window.addEventListener('cartUpdated', renderCart);

  document.addEventListener('DOMContentLoaded', () => {
    renderCart();
    if (typeof CartManager !== 'undefined') {
      CartManager.updateCartBadge();
    }
  });
</script>
@endpush

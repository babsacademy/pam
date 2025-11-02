@extends('layouts.app')

@section('title', 'Finaliser ma commande - Poissonnerie Al Maktoum')

@section('content')
<!-- Progress steps -->
<div class="bg-white border-b">
  <div class="container mx-auto px-4 py-6">
    <div class="flex items-center justify-center space-x-4">
      <div class="flex items-center">
        <div class="bg-green-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">
          <i class="fas fa-check text-sm"></i>
        </div>
        <span class="ml-2 text-sm font-medium text-gray-700 hidden sm:inline">Panier</span>
      </div>
      <div class="w-12 h-0.5 bg-[#5BA3D0]"></div>
      <div class="flex items-center">
        <div class="bg-[#0D2E45] text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">2</div>
        <span class="ml-2 text-sm font-medium text-gray-900 hidden sm:inline">Commande</span>
      </div>
      <div class="w-12 h-0.5 bg-gray-300"></div>
      <div class="flex items-center">
        <div class="bg-gray-300 text-gray-600 w-8 h-8 rounded-full flex items-center justify-center font-bold">3</div>
        <span class="ml-2 text-sm font-medium text-gray-500 hidden sm:inline">Confirmation</span>
      </div>
    </div>
  </div>
</div>

<div class="container mx-auto px-4 py-8" x-data>
  <h1 class="text-3xl font-bold text-gray-800 mb-8">
    <i class="fas fa-clipboard-check text-[#5BA3D0] mr-3"></i>Finaliser ma commande
  </h1>

  <div class="grid lg:grid-cols-3 gap-8">
    <!-- Checkout Form -->
    <div class="lg:col-span-2">
      <form id="checkout-form" class="bg-white rounded-lg shadow-md p-6 space-y-6" novalidate>
        <div id="checkout-errors" class="hidden rounded border border-red-200 bg-red-50 p-4 text-sm text-red-700"></div>

        <h2 class="text-xl font-bold text-gray-800">Informations de contact</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label for="customer-first-name" class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
            <input type="text" id="customer-first-name" name="customer[first_name]" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#5BA3D0] focus:border-transparent">
          </div>
          <div>
            <label for="customer-last-name" class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
            <input type="text" id="customer-last-name" name="customer[last_name]" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#5BA3D0]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label for="customer-phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
            <input type="tel" id="customer-phone" name="customer[phone]" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#5BA3D0]">
          </div>
          <div>
            <label for="customer-email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" id="customer-email" name="customer[email]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#5BA3D0]">
          </div>
        </div>

        <div>
          <h3 class="text-lg font-bold text-gray-800 mb-4">Méthode de livraison</h3>
          <div class="space-y-3">
            <label class="flex items-start border rounded-lg p-4 cursor-pointer hover:bg-gray-50">
              <input type="radio" name="delivery[method]" value="pickup" checked class="mt-1">
              <div class="ml-3 flex-1">
                <div class="font-medium text-gray-800">Retrait sur place</div>
                <div class="text-sm text-gray-600">Passez récupérer votre commande à notre boutique</div>
              </div>
            </label>
            <label class="flex items-start border rounded-lg p-4 cursor-pointer hover:bg-gray-50">
              <input type="radio" name="delivery[method]" value="home" class="mt-1">
              <div class="ml-3 flex-1">
                <div class="font-medium text-gray-800">Livraison à domicile</div>
                <div class="text-sm text-gray-600">Choisissez votre zone pour connaître les frais appliqués</div>
              </div>
            </label>
          </div>
        </div>

        <div id="delivery-zone-wrapper" class="hidden space-y-4" hidden aria-hidden="true">
          <div>
            <label for="delivery-zone" class="block text-sm font-medium text-gray-700 mb-2">Zone de livraison *</label>
            <select id="delivery-zone" name="delivery[zone_id]" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-[#5BA3D0]">
              <option value="">-- Sélectionnez une zone --</option>
              @foreach ($zones as $zone)
                <option value="{{ $zone->id }}"
                        data-fee="{{ (float) $zone->delivery_fee }}"
                        data-estimated="{{ $zone->estimated_time }}"
                        data-notes="{{ $zone->notes }}"
                        data-area="{{ $zone->area }}"
                        data-city="{{ $zone->city }}">
                  {{ $zone->name }}@if($zone->area) · {{ $zone->area }}@endif
                </option>
              @endforeach
            </select>
            <p id="delivery-zone-details" class="mt-2 text-sm text-gray-600"></p>
          </div>
        </div>

        <div id="delivery-address" class="hidden" hidden aria-hidden="true">
          <h3 class="text-lg font-bold text-gray-800 mb-4">Adresse de livraison</h3>
          <div class="space-y-4">
            <div>
              <label for="delivery-address-input" class="block text-sm font-medium text-gray-700 mb-2">Adresse *</label>
              <input type="text" id="delivery-address-input" name="delivery[address]" class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="delivery-city-input" class="block text-sm font-medium text-gray-700 mb-2">Ville *</label>
                <input type="text" id="delivery-city-input" name="delivery[city]" class="w-full border border-gray-300 rounded-lg px-4 py-2">
              </div>
              <div>
                <label for="delivery-notes" class="block text-sm font-medium text-gray-700 mb-2">Notes (optionnel)</label>
                <input type="text" id="delivery-notes" name="delivery[notes]" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Indications supplémentaires">
              </div>
            </div>
          </div>
        </div>

        <div>
          <h3 class="text-lg font-bold text-gray-800 mb-4">Méthode de paiement</h3>
          <div class="space-y-3">
            <label class="flex items-start border rounded-lg p-4 cursor-pointer hover:bg-gray-50">
              <input type="radio" name="payment[method]" value="cash" checked class="mt-1">
              <div class="ml-3 flex-1">
                <div class="font-medium text-gray-800">Espèces</div>
                <div class="text-sm text-gray-600">Payez à la livraison ou au retrait</div>
              </div>
            </label>
            {{-- <label class="flex items-start border rounded-lg p-4 cursor-pointer hover:bg-gray-50">
              <input type="radio" name="payment[method]" value="mobile" class="mt-1">
              <div class="ml-3 flex-1">
                <div class="font-medium text-gray-800">Mobile Money</div>
                <div class="text-sm text-gray-600">Orange Money, Free Money ou T-Money</div>
              </div>
            </label> --}}
          </div>
        </div>

        <div class="border-t pt-6">
          <button type="submit" id="checkout-submit" class="w-full bg-[#5BA3D0] hover:bg-[#4A8FBD] text-white font-bold py-4 px-6 rounded-lg transition shadow-lg flex items-center justify-center gap-2">
            <span>Confirmer la commande</span>
            <span id="checkout-loading" class="hidden animate-spin"><i class="fas fa-spinner"></i></span>
          </button>
        </div>
      </form>
    </div>

    <!-- Order Summary -->
    <div class="lg:col-span-1">
      <div class="bg-white rounded-lg shadow-md p-6 sticky top-24 space-y-4">
        <h2 class="text-xl font-bold text-gray-800 border-b pb-3">Résumé</h2>
        <div class="space-y-3">
          <ul id="checkout-items" class="space-y-3"></ul>
        </div>

        <div class="space-y-3 border-t pt-4">
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Articles:</span>
            <span class="font-medium text-gray-800" id="checkout-items-count">0</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Poids total:</span>
            <span class="font-medium text-gray-800" id="checkout-total-weight">0 kg</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Sous-total:</span>
            <span class="font-medium text-gray-800" id="checkout-subtotal">0 F CFA</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Livraison:</span>
            <span class="font-medium text-gray-800" id="delivery-fee">0 F CFA</span>
          </div>
        </div>

        <div class="flex justify-between items-baseline pt-2 border-t">
          <span class="text-lg font-bold text-gray-800">Total:</span>
          <div class="text-right">
            <div class="text-3xl font-bold text-[#0D2E45]" id="checkout-total">0</div>
            <div class="text-sm text-gray-600">F CFA</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@php
    $zoneOptions = $zones->map(function ($zone) {
        return [
            'id' => $zone->id,
            'name' => $zone->name,
            'city' => $zone->city,
            'area' => $zone->area,
            'delivery_fee' => (float) $zone->delivery_fee,
            'estimated_time' => $zone->estimated_time,
            'notes' => $zone->notes,
        ];
    })->values();
@endphp
<script>
  (function () {
    const zonesFromServer = @json($zoneOptions);

    const form = document.getElementById('checkout-form');
    const cartList = document.getElementById('checkout-items');
    const itemsCountEl = document.getElementById('checkout-items-count');
    const totalWeightEl = document.getElementById('checkout-total-weight');
    const subtotalEl = document.getElementById('checkout-subtotal');
    const deliveryFeeEl = document.getElementById('delivery-fee');
    const totalEl = document.getElementById('checkout-total');
    const deliveryRadios = form.querySelectorAll('input[name="delivery[method]"]');
    const deliveryAddressBlock = document.getElementById('delivery-address');
    const deliveryZoneWrapper = document.getElementById('delivery-zone-wrapper');
    const deliveryZoneSelect = document.getElementById('delivery-zone');
    const deliveryZoneDetails = document.getElementById('delivery-zone-details');
    const submitButton = document.getElementById('checkout-submit');
    const loadingIcon = document.getElementById('checkout-loading');
    const errorsContainer = document.getElementById('checkout-errors');

    let cartItems = [];
    let selectedZone = null;

    const formatCurrency = (value) => {
        const num = parseFloat(value);
        const rounded = Math.round(Number.isFinite(num) ? num : 0);
        return new Intl.NumberFormat('fr-FR').format(rounded) + ' F CFA';
    };
    const formatWeight = (value) => Number(value).toFixed(2) + ' kg';

    function ensureCart() {
      if (typeof CartManager === 'undefined') {
        console.error('CartManager non disponible');
        return [];
      }

      const cart = CartManager.getCart();
      if (!cart.length) {
        window.location.href = '/panier';
        return [];
      }

      return cart;
    }

    function renderCart(cart) {
      cartList.innerHTML = '';

      cart.forEach(item => {
        const itemTotal = Number(item.price_per_kg || 0) * Number(item.quantity_kg || 0);
        const li = document.createElement('li');
        li.className = 'flex items-start justify-between gap-3';
        li.innerHTML = `
          <div>
            <p class="font-medium text-gray-800">${item.name}</p>
            <p class="text-sm text-gray-500">${formatCurrency(item.price_per_kg)} / kg · ${Number(item.quantity_kg).toFixed(2)} kg</p>
          </div>
          <div class="text-right text-sm font-semibold text-[#0D2E45]">
            ${formatCurrency(itemTotal)}
          </div>
        `;
        cartList.appendChild(li);
      });

      const totals = CartManager.getTotals();
      itemsCountEl.textContent = totals.count;
      totalWeightEl.textContent = formatWeight(totals.weight);
      subtotalEl.textContent = formatCurrency(totals.subtotal);

      const fee = selectedZone ? selectedZone.delivery_fee : 0;
      deliveryFeeEl.textContent = formatCurrency(fee);
      totalEl.textContent = formatCurrency(totals.subtotal + fee);
    }

    function populateZones() {
      deliveryZoneSelect.innerHTML = '<option value="">-- Sélectionnez une zone --</option>';
      zonesFromServer.forEach(zone => {
        const option = document.createElement('option');
        option.value = zone.id;
        option.textContent = zone.name + (zone.area ? ` · ${zone.area}` : '');
        option.dataset.fee = zone.delivery_fee;
        deliveryZoneSelect.appendChild(option);
      });
    }

    function updateZoneDetails(zone) {
      if (!zone) {
        deliveryZoneDetails.textContent = '';
        return;
      }

      const parts = [];
      if (zone.delivery_fee) {
        parts.push(`Frais: ${formatCurrency(zone.delivery_fee)}`);
      }
      if (zone.estimated_time) {
        parts.push(`Délai estimé: ${zone.estimated_time}`);
      }
      if (zone.notes) {
        parts.push(zone.notes);
      }

      deliveryZoneDetails.textContent = parts.join(' · ');
    }

    function setSectionVisibility(element, isVisible) {
      if (!element) {
        return;
      }

      element.classList.toggle('hidden', !isVisible);
      element.toggleAttribute('hidden', !isVisible);
      element.setAttribute('aria-hidden', isVisible ? 'false' : 'true');
    }

    function toggleDeliveryBlocks(method) {
      const isHome = method === 'home';
      setSectionVisibility(deliveryAddressBlock, isHome);
      setSectionVisibility(deliveryZoneWrapper, isHome);

      if (!isHome) {
        deliveryZoneSelect.value = '';
        selectedZone = null;
        updateZoneDetails(null);
        renderCart(cartItems);
      }
    }

    function showErrors(messages) {
      if (!messages || messages.length === 0) {
        errorsContainer.classList.add('hidden');
        errorsContainer.innerHTML = '';
        return;
      }

      errorsContainer.innerHTML = '<ul class="list-disc pl-5 space-y-1"></ul>';
      const list = errorsContainer.querySelector('ul');
      messages.forEach(message => {
        const li = document.createElement('li');
        li.textContent = message;
        list.appendChild(li);
      });
      errorsContainer.classList.remove('hidden');
    }

    function setLoading(state) {
      submitButton.disabled = state;
      submitButton.classList.toggle('opacity-70', state);
      loadingIcon.classList.toggle('hidden', !state);
    }

    function gatherPayload() {
      const formData = new FormData(form);
      const deliveryMethod = formData.get('delivery[method]') || 'pickup';

      const payload = {
        customer: {
          first_name: formData.get('customer[first_name]')?.trim(),
          last_name: formData.get('customer[last_name]')?.trim(),
          phone: formData.get('customer[phone]')?.trim(),
          email: formData.get('customer[email]')?.trim() || null,
        },
        delivery: {
          method: deliveryMethod,
          zone_id: deliveryMethod === 'home' ? Number(formData.get('delivery[zone_id]')) || null : null,
          address: deliveryMethod === 'home' ? formData.get('delivery[address]')?.trim() || null : null,
          city: deliveryMethod === 'home' ? formData.get('delivery[city]')?.trim() || null : null,
          notes: deliveryMethod === 'home' ? formData.get('delivery[notes]')?.trim() || null : null,
        },
        payment: {
          method: formData.get('payment[method]') || 'cash',
        },
        items: cartItems.map(item => ({
          product_id: item.product_id,
          quantity_kg: Number(item.quantity_kg),
        })),
      };

      return payload;
    }

    function handleDeliveryChange() {
      deliveryRadios.forEach(radio => {
        radio.addEventListener('change', () => {
          if (!radio.checked) {
            return;
          }

          toggleDeliveryBlocks(radio.value);
        });
      });
    }

    function handleZoneChange() {
      deliveryZoneSelect.addEventListener('change', () => {
        const zoneId = Number(deliveryZoneSelect.value) || null;
        selectedZone = zonesFromServer.find(zone => zone.id === zoneId) || null;
        updateZoneDetails(selectedZone);
        renderCart(cartItems);
      });
    }

    async function submitOrder(event) {
      event.preventDefault();

      const payload = gatherPayload();

      const missing = [];
      if (!payload.customer.first_name) missing.push('Le prénom est obligatoire.');
      if (!payload.customer.last_name) missing.push('Le nom est obligatoire.');
      if (!payload.customer.phone) missing.push('Le téléphone est obligatoire.');
      if (payload.delivery.method === 'home' && !payload.delivery.zone_id) missing.push('Veuillez sélectionner une zone de livraison.');
      if (payload.items.length === 0) missing.push('Votre panier est vide.');

      if (missing.length) {
        showErrors(missing);
        return;
      }

      showErrors([]);
      setLoading(true);

      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const response = await fetch('/api/cart/checkout', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
          },
          body: JSON.stringify(payload),
          credentials: 'same-origin',
        });

        if (!response.ok) {
          const data = await response.json();
          const messages = [];
          if (data?.errors) {
            Object.values(data.errors).forEach(errArr => {
              errArr.forEach(e => messages.push(e));
            });
          } else if (data?.message) {
            messages.push(data.message);
          } else {
            messages.push('Une erreur est survenue lors de la validation.');
          }
          showErrors(messages);
          return;
        }

        const data = await response.json();
        if (typeof CartManager !== 'undefined') {
          CartManager.clearCart();
        }

        if (data?.redirect_url) {
          window.location.href = data.redirect_url;
        } else {
          window.location.href = '/confirmation';
        }
      } catch (error) {
        console.error(error);
        showErrors(['Impossible de finaliser la commande pour le moment.']);
      } finally {
        setLoading(false);
      }
    }

    function init() {
      cartItems = ensureCart();
      if (!cartItems.length) {
        return;
      }

      populateZones();
      renderCart(cartItems);
      handleDeliveryChange();
      handleZoneChange();

      const initialMethod = Array.from(deliveryRadios).find(radio => radio.checked)?.value || 'pickup';
      toggleDeliveryBlocks(initialMethod);

      form.addEventListener('submit', submitOrder);

      deliveryRadios.forEach(radio => {
        if (radio.checked) {
          toggleDeliveryBlocks(radio.value);
        }
      });

      if (!zonesFromServer.length) {
        fetch('/api/delivery-zones', { headers: { 'Accept': 'application/json' } })
          .then(res => res.json())
          .then(({ data }) => {
            if (Array.isArray(data)) {
              data.forEach(zone => zonesFromServer.push(zone));
              populateZones();
            }
          })
          .catch(() => {});
      }
    }

    document.addEventListener('DOMContentLoaded', init);
  })();
</script>
@endpush

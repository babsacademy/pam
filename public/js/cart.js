/**
 * CART MANAGEMENT - Mareyage Yoff
 *
 * Ce fichier gère le panier côté client (localStorage).
 * EN PRODUCTION LARAVEL: Remplacer par des appels AJAX vers l'API Laravel
 * et gérer le panier en session côté serveur.
 *
 * ROUTES LARAVEL À CRÉER:
 * - POST /api/cart/add - Ajouter au panier
 * - GET /api/cart - Obtenir le panier
 * - PUT /api/cart/{item} - Mettre à jour quantité
 * - DELETE /api/cart/{item} - Supprimer du panier
 * - DELETE /api/cart - Vider le panier
 */

// Cart Storage Key
const CART_STORAGE_KEY = 'mareyage_yoff_cart';
const MIN_QUANTITY = 1;
const QUANTITY_STEP = 1;

const roundTo = (value, decimals = 2) => {
  const factor = 10 ** decimals;
  const numeric = Number.isFinite(value) ? value : parseFloat(value);

  if (!Number.isFinite(numeric)) {
    return 0;
  }

  return Math.round((numeric + Number.EPSILON) * factor) / factor;
};

const parseNumber = (value, fallback = 0) => {
  const numeric = Number.isFinite(value) ? value : parseFloat(value);

  return Number.isFinite(numeric) ? numeric : fallback;
};

const normalizeProductId = (value) => {
  if (value === null || value === undefined) {
    return null;
  }

  const id = String(value).trim();

  return id.length ? id : null;
};

// Cart Manager Object
const CartManager = {

  ensureArray(value) {
    return Array.isArray(value) ? value : [];
  },

  roundCurrency(value) {
    return roundTo(parseNumber(value, 0), 2);
  },

  roundQuantity(value) {
    return roundTo(parseNumber(value, MIN_QUANTITY), 2);
  },

  clampQuantity(quantity, stock = Number.POSITIVE_INFINITY) {
    const normalizedStock = Number.isFinite(stock)
      ? Math.max(MIN_QUANTITY, parseNumber(stock, MIN_QUANTITY))
      : Number.POSITIVE_INFINITY;

    const normalizedQuantity = Math.max(MIN_QUANTITY, parseNumber(quantity, MIN_QUANTITY));

    return this.roundQuantity(Math.min(normalizedStock, normalizedQuantity));
  },

  normalizeItem(raw) {
    const productId = normalizeProductId(raw?.product_id);

    if (!productId) {
      return null;
    }

    const name = String(raw?.name ?? '').trim();

    if (!name) {
      return null;
    }

    const price = Math.max(0, parseNumber(raw?.price_per_kg, 0));

    if (price <= 0) {
      return null;
    }

    const stockInput = raw?.stock_kg;
    const normalizedStock = stockInput === null || stockInput === undefined || stockInput === ''
      ? Number.POSITIVE_INFINITY
      : Math.max(MIN_QUANTITY, parseNumber(stockInput, MIN_QUANTITY));

    const quantity = this.clampQuantity(raw?.quantity_kg ?? MIN_QUANTITY, normalizedStock);

    const productUrl = typeof raw?.product_url === 'string' && raw.product_url.trim().length
      ? raw.product_url.trim()
      : null;

    const addedAt = Number.isFinite(parseNumber(raw?.added_at))
      ? parseNumber(raw?.added_at)
      : Date.now();

    return {
      product_id: productId,
      name,
      price_per_kg: this.roundCurrency(price),
      quantity_kg: quantity,
      total: this.roundCurrency(price * quantity),
      stock_kg: normalizedStock,
      product_url: productUrl,
      added_at: addedAt,
    };
  },

  sanitizeCart(items) {
    const sanitized = [];
    const indexById = new Map();

    this.ensureArray(items).forEach((raw) => {
      const item = this.normalizeItem(raw);

      if (!item) {
        return;
      }

      if (indexById.has(item.product_id)) {
        const existingIndex = indexById.get(item.product_id);
        const existing = sanitized[existingIndex];

        const stock = Number.isFinite(existing.stock_kg) && Number.isFinite(item.stock_kg)
          ? Math.min(existing.stock_kg, item.stock_kg)
          : (Number.isFinite(existing.stock_kg) ? existing.stock_kg : item.stock_kg);

        existing.stock_kg = stock;
        existing.quantity_kg = this.clampQuantity(existing.quantity_kg + item.quantity_kg, stock);
        existing.total = this.roundCurrency(existing.price_per_kg * existing.quantity_kg);
        existing.product_url = existing.product_url ?? item.product_url;
        existing.added_at = Math.min(existing.added_at, item.added_at);
      } else {
        indexById.set(item.product_id, sanitized.length);
        sanitized.push(item);
      }
    });

    return sanitized;
  },

  /**
   * Get cart from localStorage
   * @returns {Array} Cart items
   */
  getCart() {
    if (typeof localStorage === 'undefined') {
      return [];
    }

    try {
      const raw = localStorage.getItem(CART_STORAGE_KEY) || '[]';
      const parsed = JSON.parse(raw);
      const sanitized = this.sanitizeCart(parsed);
      const sanitizedJson = JSON.stringify(sanitized);

      if (sanitizedJson !== raw) {
        localStorage.setItem(CART_STORAGE_KEY, sanitizedJson);
      }

      return sanitized;
    } catch (e) {
      console.error('Error parsing cart:', e);
      return [];
    }
  },

  /**
   * Save cart to localStorage
   * @param {Array} cart - Cart items
   */
  saveCart(cart) {
    if (typeof localStorage === 'undefined') {
      return;
    }

    const sanitized = this.sanitizeCart(cart);
    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(sanitized));
    this.updateCartBadge(sanitized);
    this.dispatchCartUpdateEvent(sanitized);
    this.syncWithServer(sanitized);
  },

  /**
   * Add item to cart
   * @param {Object} item - Product item
   * @returns {Object} Updated cart item
   */
  addItem(item) {
    const cart = this.getCart();
    const normalizedItem = this.normalizeItem(item);

    if (!normalizedItem) {
      throw new Error('Données du produit invalides');
    }

    const existingIndex = cart.findIndex(i => i.product_id === normalizedItem.product_id);

    if (existingIndex > -1) {
      const existing = cart[existingIndex];
      const stock = Number.isFinite(existing.stock_kg) && Number.isFinite(normalizedItem.stock_kg)
        ? Math.min(existing.stock_kg, normalizedItem.stock_kg)
        : (Number.isFinite(existing.stock_kg) ? existing.stock_kg : normalizedItem.stock_kg);

      existing.stock_kg = stock;
      existing.price_per_kg = normalizedItem.price_per_kg;
      existing.quantity_kg = this.clampQuantity(existing.quantity_kg + normalizedItem.quantity_kg, stock);
      existing.total = this.roundCurrency(existing.price_per_kg * existing.quantity_kg);
      existing.product_url = existing.product_url ?? normalizedItem.product_url;
      existing.added_at = Math.min(existing.added_at, normalizedItem.added_at);
    } else {
      cart.push(normalizedItem);
    }

    this.saveCart(cart);
    return cart;
  },

  /**
   * Remove item from cart
   * @param {string|number} productId - Product ID
   */
  removeItem(productId) {
    const normalizedId = normalizeProductId(productId);

    if (!normalizedId) {
      return;
    }

    let cart = this.getCart();
    cart = cart.filter(item => item.product_id !== normalizedId);
    this.saveCart(cart);
  },

  /**
   * Update item quantity
   * @param {string|number} productId - Product ID
   * @param {number} quantity - New quantity in kg
   */
  updateQuantity(productId, quantity) {
    const normalizedId = normalizeProductId(productId);

    if (!normalizedId) {
      return;
    }

    const cart = this.getCart();
    const itemIndex = cart.findIndex(item => item.product_id === normalizedId);

    if (itemIndex === -1) {
      return;
    }

    const item = cart[itemIndex];
    const clampedQty = this.clampQuantity(quantity, item.stock_kg);

    if (clampedQty <= 0) {
      cart.splice(itemIndex, 1);
    } else {
      item.quantity_kg = clampedQty;
      item.total = this.roundCurrency(item.price_per_kg * item.quantity_kg);
    }

    this.saveCart(cart);
  },

  /**
   * Clear entire cart
   */
  clearCart() {
    localStorage.removeItem(CART_STORAGE_KEY);
    this.updateCartBadge([]);
    this.dispatchCartUpdateEvent([]);
    this.syncWithServer([]);
  },

  /**
   * Get cart totals
   * @returns {Object} Cart totals (subtotal, items_count, total_weight)
   */
  getCartTotals(cartOverride = null) {
    const cart = cartOverride ?? this.getCart();
    return {
      subtotal: this.roundCurrency(cart.reduce((sum, item) => sum + parseNumber(item.total, 0), 0)),
      items_count: cart.length,
      total_weight: this.roundQuantity(cart.reduce((sum, item) => sum + parseNumber(item.quantity_kg, 0), 0)),
    };
  },

  /**
   * Update cart badge in header
   */
  updateCartBadge(cartOverride = null) {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;

    const cart = cartOverride ?? this.getCart();
    const totals = {
      items_count: cart.length,
    };

    badge.textContent = totals.items_count;
    badge.dataset.count = totals.items_count;

    // Show/hide badge
    if (totals.items_count === 0) {
      badge.classList.add('hidden');
    } else {
      badge.classList.remove('hidden');
    }
  },

  /**
   * Dispatch custom event when cart is updated
   */
  dispatchCartUpdateEvent(cartOverride = null) {
    window.dispatchEvent(new CustomEvent('cartUpdated', {
      detail: this.getCartTotals(cartOverride ?? undefined)
    }));
  },

  async syncWithServer(cart) {
    if (typeof fetch === 'undefined') {
      return;
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!token) {
      return;
    }

    const sanitizedCart = this.sanitizeCart(cart);

    const payload = {
      items: sanitizedCart
        .filter(item => item && item.product_id)
        .map(item => ({
          product_id: item.product_id,
          quantity_kg: Number(item.quantity_kg),
        })),
    };

    try {
      await fetch('/api/cart/sync', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify(payload),
        credentials: 'same-origin',
      });
    } catch (error) {
      console.debug('Cart sync failed', error);
    }
  }
};

// Initialize cart badge on page load
document.addEventListener('DOMContentLoaded', () => {
  CartManager.updateCartBadge();
});

// Listen for storage changes (multi-tab sync)
window.addEventListener('storage', (e) => {
  if (e.key === CART_STORAGE_KEY) {
    CartManager.updateCartBadge();
    CartManager.dispatchCartUpdateEvent();
  }
});

// Export for use in other scripts
window.CartManager = CartManager;

// Helper functions for UI interactions
function adjustQuantityInput(targetId, delta) {
  const input = document.getElementById(targetId);
  if (!input) return;

  const current = parseFloat(input.value) || MIN_QUANTITY;
  const max = parseFloat(input.getAttribute('max')) || Number.POSITIVE_INFINITY;
  const next = Math.min(max, Math.max(MIN_QUANTITY, current + delta));

  input.value = next.toFixed(2);
  input.dispatchEvent(new Event('change', { bubbles: true }));
}

function handleAddToCart(button) {
  // Try to find card (article) or use button's own data attributes
  const card = button.closest('article');

  // Get product data from button or card
  const productId = button.dataset.productId || card?.dataset.productId;
  const productName = button.dataset.productName || card?.dataset.productName;
  const price = button.dataset.price || card?.dataset.price;
  const stock = parseFloat((button.dataset.stock || card?.dataset.stock) ?? Number.POSITIVE_INFINITY);

  if (!productId || !productName || !price) {
    console.error('Missing product data on button or card');
    alert('Erreur: données du produit manquantes.');
    return;
  }

  const quantityInputId = button.dataset.quantityInput;
  const quantityInput = quantityInputId ? document.getElementById(quantityInputId) : null;
  const quantity = quantityInput ? parseFloat(quantityInput.value) : MIN_QUANTITY;

  if (Number.isNaN(quantity) || quantity <= 0) {
    alert('Veuillez sélectionner une quantité valide.');
    return;
  }

  if (quantity > stock) {
    alert('La quantité dépasse le stock disponible.');
    return;
  }

  try {
    CartManager.addItem({
      product_id: productId,
      name: productName,
      price_per_kg: parseFloat(price),
      quantity_kg: quantity,
      stock_kg: stock,
      product_url: (button.dataset.productUrl || card?.dataset.productUrl) ?? null,
    });

    CartManager.updateCartBadge();

    if (typeof ToastManager !== 'undefined') {
      ToastManager.show(`${productName} ajouté au panier (${quantity} kg)`, 'success');
    }

    const originalText = button.querySelector('span')?.textContent;
    button.disabled = true;
    if (originalText) {
      button.querySelector('span').textContent = 'Ajouté !';
    }
    setTimeout(() => {
      button.disabled = false;
      if (originalText) {
        button.querySelector('span').textContent = originalText;
      }
    }, 1500);
  } catch (error) {
    console.error('Erreur lors de l\'ajout au panier:', error);
    if (typeof ToastManager !== 'undefined') {
      ToastManager.show('Erreur lors de l\'ajout au panier', 'error');
    } else {
      alert('Erreur lors de l\'ajout au panier: ' + error.message);
    }
  }
}

document.addEventListener('click', (event) => {
  const decreaseBtn = event.target.closest('.qty-decrease');
  if (decreaseBtn) {
    const targetId = decreaseBtn.dataset.target;
    adjustQuantityInput(targetId, -QUANTITY_STEP);
    return;
  }

  const increaseBtn = event.target.closest('.qty-increase');
  if (increaseBtn) {
    const targetId = increaseBtn.dataset.target;
    adjustQuantityInput(targetId, QUANTITY_STEP);
    return;
  }

  const addToCartBtn = event.target.closest('.add-to-cart-btn');
  if (addToCartBtn) {
    event.preventDefault();
    handleAddToCart(addToCartBtn);
    return;
  }
});

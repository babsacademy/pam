

/**
 * Al Maktoum - Gestionnaire de panier et notifications
 * Version: 2.0.1
 * 
 * Gère:
 * - Notifications toast (ToastManager)
 * - Panier d'achat avec localStorage (CartManager)
 * - Interface utilisateur et événements
 */
document.addEventListener('DOMContentLoaded', () => {
  // --- UTILITAIRES ---
  const Utils = {
    /**
     * Convertit une valeur en nombre, avec valeur par défaut si invalide
     * @param {*} value - Valeur à convertir
     * @param {number} defaultValue - Valeur par défaut si conversion échoue
     * @returns {number} - Nombre valide
     */
    toNumber(value, defaultValue = 0) {
      const num = parseFloat(value);
      return Number.isFinite(num) ? num : defaultValue;
    },

    /**
     * Limite une valeur entre min et max
     * @param {number} value - Valeur à limiter
     * @param {number} min - Valeur minimale
     * @param {number} max - Valeur maximale
     * @returns {number} - Valeur limitée
     */
    clamp(value, min, max) {
      return Math.max(min, Math.min(value, max));
    },

    /**
     * Arrondit une valeur au pas spécifié
     * @param {number} value - Valeur à arrondir
     * @param {number} step - Pas d'arrondi
     * @returns {number} - Valeur arrondie
     */
    roundToStep(value, step) {
      if (step === 0) return value;
      return Math.round(value / step) * step;
    },

    /**
     * Crée une fonction debounce
     * @param {Function} func - Fonction à debouncer
     * @param {number} wait - Délai en ms
     * @returns {Function} - Fonction debouncée
     */
    debounce(func, wait = 300) {
      let timeout;
      return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
      };
    },

    /**
     * Formate un nombre avec 2 décimales
     * @param {number} value - Valeur à formater
     * @returns {string} - Chaîne formatée
     */
    formatNumber(value) {
      return this.toNumber(value).toFixed(2);
    }
  };

  // --- GESTIONNAIRE DE NOTIFICATIONS (TOAST) ---
  const ToastManager = {
    container: null,
    
    /**
     * Initialise ou récupère le conteneur de toast
     * @returns {HTMLElement} - Conteneur de toast
     * @private
     */
    _getContainer() {
      if (this.container) return this.container;
      
      // Créer le conteneur s'il n'existe pas
      this.container = document.getElementById('toast-container');
      if (!this.container) {
        this.container = document.createElement('div');
        this.container.id = 'toast-container';
        this.container.className = 'fixed top-4 right-4 z-50 flex flex-col gap-2';
        this.container.setAttribute('role', 'region');
        this.container.setAttribute('aria-label', 'Notifications');
        document.body.appendChild(this.container);
      }
      
      return this.container;
    },
    
    /**
     * Affiche une notification toast
     * @param {string} message - Message à afficher
     * @param {string} type - Type de notification ('success' ou 'error')
     */
    show(message, type = 'success') {
      const container = this._getContainer();
      
      // Créer l'élément toast avec accessibilité
      const toast = document.createElement('div');
      const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
      const icon = type === 'success' ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-exclamation-circle"></i>';

      toast.className = `flex items-center gap-3 text-white text-sm font-semibold px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 animate-slide-up ${bgColor}`;
      toast.setAttribute('role', 'status');
      toast.setAttribute('aria-live', 'polite');
      toast.innerHTML = `<span>${icon}</span><p>${message}</p>`;

      // Ajouter au conteneur
      container.appendChild(toast);

      // Configurer la suppression avec transition
      const removeToast = () => {
        toast.classList.add('opacity-0', 'translate-y-4');
        // Attacher l'écouteur une seule fois avant de déclencher la transition
        toast.addEventListener('transitionend', () => toast.remove(), { once: true });
      };

      setTimeout(removeToast, 3000);
    }
  };

  // --- GESTIONNAIRE DU PANIER (LOGIQUE DE DONNÉES) ---
  const CartManager = {
    STORAGE_KEY: 'al_maktoum_cart',
    MIN_QUANTITY: 0.5,
    QUANTITY_STEP: 0.5,
    
    // Garde une trace des opérations récentes pour éviter les doublons
    _recentOperations: new Map(),
    
    /**
     * Normalise les valeurs pour le stockage JSON
     * @param {Object} item - Élément à normaliser
     * @returns {Object} - Élément normalisé
     * @private
     */
    _normalizeForStorage(item) {
      const normalized = { ...item };
      
      // Convertir Infinity en null pour le stockage JSON
      if (normalized.stock_kg === Number.POSITIVE_INFINITY) {
        normalized.stock_kg = null;
      }
      
      return normalized;
    },
    
    /**
     * Normalise les valeurs après lecture du stockage
     * @param {Object} item - Élément à normaliser
     * @returns {Object} - Élément normalisé
     * @private
     */
    _normalizeFromStorage(item) {
      return {
        ...item,
        quantity_kg: Utils.toNumber(item.quantity_kg, this.MIN_QUANTITY),
        price_per_kg: Utils.toNumber(item.price_per_kg, 0),
        // Convertir null en Infinity pour l'utilisation en mémoire
        stock_kg: item.stock_kg === null ? Number.POSITIVE_INFINITY : Utils.toNumber(item.stock_kg, Number.POSITIVE_INFINITY)
      };
    },
    
    /**
     * Récupère le panier depuis localStorage
     * @returns {Array} - Tableau d'articles du panier
     * @private
     */
    _getCart() {
      try {
        const cartData = localStorage.getItem(this.STORAGE_KEY) || '[]';
        const cart = JSON.parse(cartData);
        
        // Normaliser les types numériques
        return Array.isArray(cart) ? cart.map(item => this._normalizeFromStorage(item)) : [];
      } catch (e) {
        console.error('Erreur lors de la récupération du panier:', e);
        return [];
      }
    },

    /**
     * Sauvegarde le panier dans localStorage et déclenche l'événement
     * @param {Array} cart - Panier à sauvegarder
     * @private
     */
    _saveCart(cart) {
      try {
        // Normaliser les valeurs pour le stockage
        const normalizedCart = cart.map(item => this._normalizeForStorage(item));
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(normalizedCart));
        
        // Déclencher l'événement avec les détails du panier
        window.dispatchEvent(new CustomEvent('cart-updated', { 
          detail: { cart: cart } 
        }));
      } catch (e) {
        console.error('Erreur lors de la sauvegarde du panier:', e);
        ToastManager.show('Erreur lors de la sauvegarde du panier.', 'error');
      }
    },

    /**
     * Vérifie si une opération a été effectuée récemment (anti-doublon)
     * @param {string} key - Clé d'opération
     * @returns {boolean} - True si l'opération est un doublon
     * @private
     */
    _isRecentOperation(key) {
      if (this._recentOperations.has(key)) {
        return true;
      }
      
      this._recentOperations.set(key, true);
      setTimeout(() => this._recentOperations.delete(key), 300);
      return false;
    },

    /**
     * Ajoute un article au panier
     * @param {Object} product - Produit à ajouter
     */
    addItem(product) {
      // Vérifier si c'est un doublon d'opération (sans Date.now())
      const opKey = `add-${product.product_id}`;
      if (this._isRecentOperation(opKey)) return;
      
      const cart = this._getCart();
      
      // Normaliser les valeurs numériques
      const quantity = Utils.toNumber(product.quantity_kg, this.MIN_QUANTITY);
      const roundedQuantity = Utils.roundToStep(quantity, this.QUANTITY_STEP);
      const finalQuantity = Utils.clamp(roundedQuantity, this.MIN_QUANTITY, Number.POSITIVE_INFINITY);
      
      const stock = Utils.toNumber(product.stock_kg, Number.POSITIVE_INFINITY);
      
      // Vérifier le stock si défini
      if (Number.isFinite(stock) && finalQuantity > stock) {
        ToastManager.show('La quantité dépasse le stock disponible.', 'error');
        return;
      }

      // Normaliser le produit
      const normalizedProduct = {
        product_id: product.product_id,
        name: product.name || 'Produit',
        price_per_kg: Utils.toNumber(product.price_per_kg, 0),
        stock_kg: stock,
        product_url: product.product_url || '',
        quantity_kg: finalQuantity
      };

      // Vérifier si l'article existe déjà
      const existingItem = cart.find(item => item.product_id === normalizedProduct.product_id);

      if (existingItem) {
        // Mettre à jour la quantité en respectant le stock
        const newQuantity = existingItem.quantity_kg + finalQuantity;
        const roundedNewQuantity = Utils.roundToStep(newQuantity, this.QUANTITY_STEP);
        existingItem.quantity_kg = Number.isFinite(stock) 
          ? Utils.clamp(roundedNewQuantity, this.MIN_QUANTITY, stock)
          : Utils.clamp(roundedNewQuantity, this.MIN_QUANTITY, Number.POSITIVE_INFINITY);
      } else {
        // Ajouter le nouvel article
        cart.push(normalizedProduct);
      }

      this._saveCart(cart);
      ToastManager.show(`${normalizedProduct.name} ajouté au panier.`);
    },

    /**
     * Met à jour la quantité d'un article
     * @param {string} productId - ID du produit
     * @param {number|string} newQuantity - Nouvelle quantité
     */
    updateItemQuantity(productId, newQuantity) {
      let cart = this._getCart();
      const item = cart.find(item => item.product_id === productId);

      if (!item) return;

      // Normaliser et arrondir la quantité
      const quantity = Utils.toNumber(newQuantity, this.MIN_QUANTITY);
      const roundedQuantity = Utils.roundToStep(quantity, this.QUANTITY_STEP);
      const stock = Utils.toNumber(item.stock_kg, Number.POSITIVE_INFINITY);
      
      // Appliquer les limites (min et stock)
      item.quantity_kg = Number.isFinite(stock)
        ? Utils.clamp(roundedQuantity, this.MIN_QUANTITY, stock)
        : Utils.clamp(roundedQuantity, this.MIN_QUANTITY, Number.POSITIVE_INFINITY);

      this._saveCart(cart);
    },

    /**
     * Supprime un article du panier
     * @param {string} productId - ID du produit à supprimer
     */
    removeItem(productId) {
      // Vérifier si c'est un doublon d'opération (sans Date.now())
      const opKey = `remove-${productId}`;
      if (this._isRecentOperation(opKey)) return;
      
      let cart = this._getCart();
      cart = cart.filter(item => item.product_id !== productId);
      this._saveCart(cart);
      ToastManager.show('Article retiré du panier.', 'success');
    },

    /**
     * Récupère le panier actuel
     * @returns {Array} - Tableau d'articles du panier
     */
    getCart() {
      return this._getCart();
    },

    /**
     * Calcule les totaux du panier
     * @returns {Object} - Totaux (count, weight, subtotal)
     */
    getTotals() {
      const cart = this._getCart();
      return {
        // count représente le nombre d'articles (length)
        count: cart.length,
        // Poids total (somme des quantités)
        weight: cart.reduce((sum, item) => sum + Utils.toNumber(item.quantity_kg, 0), 0),
        // Sous-total (prix × quantité)
        subtotal: cart.reduce((sum, item) => {
          const price = Utils.toNumber(item.price_per_kg, 0);
          const quantity = Utils.toNumber(item.quantity_kg, 0);
          return sum + (price * quantity);
        }, 0),
      };
    }
  };

  // --- LOGIQUE D'INTERFACE (UI) ---
  
  /**
   * Met à jour le badge du panier
   */
  function updateCartBadge() {
    const totals = CartManager.getTotals();
    const badge = document.getElementById('cart-badge');
    if (badge) {
      badge.textContent = totals.count;
      badge.classList.toggle('hidden', totals.count === 0);
      // Stocker le nombre d'articles dans une variable de session pour persistance
      sessionStorage.setItem('cart_badge_count', totals.count);
    }
  }
  
  /**
   * Initialise le badge du panier au chargement de la page
   */
  function initCartBadge() {
    const badge = document.getElementById('cart-badge');
    if (badge) {
      // Utiliser l'API publique pour récupérer le panier
      const cart = CartManager.getCart();
      const count = cart.length;
      
      // Mettre à jour le badge
      badge.textContent = count;
      badge.classList.toggle('hidden', count === 0);
    }
  }

  // Debouncer pour les ajustements de quantité
  const debouncedUpdateQuantity = Utils.debounce((productId, quantity) => {
    CartManager.updateItemQuantity(productId, quantity);
  }, 300);

  // Écouteur pour les clics sur toute la page (délégation d'événements)
  document.body.addEventListener('click', e => {
    // Bouton "Ajouter au panier"
    const addToCartBtn = e.target.closest('.add-to-cart-btn');
    if (addToCartBtn) {
      const quantityInputId = addToCartBtn.dataset.quantityInput;
      const quantityInput = document.getElementById(quantityInputId);
      
      const product = {
        product_id: addToCartBtn.dataset.productId,
        name: addToCartBtn.dataset.productName,
        price_per_kg: addToCartBtn.dataset.price,
        stock_kg: addToCartBtn.dataset.stock,
        product_url: addToCartBtn.dataset.productUrl,
        quantity_kg: quantityInput ? quantityInput.value : CartManager.MIN_QUANTITY
      };

      CartManager.addItem(product);
      return;
    }

    // Boutons +/- sur la page produit
    const qtyAdjustBtn = e.target.closest('.qty-adjust');
    if (qtyAdjustBtn) {
      const targetId = qtyAdjustBtn.dataset.target;
      const input = document.getElementById(targetId);
      if (!input) return;

      const delta = Utils.toNumber(qtyAdjustBtn.dataset.delta, 0);
      const current = Utils.toNumber(input.value, CartManager.MIN_QUANTITY);
      const max = Utils.toNumber(input.max, Number.POSITIVE_INFINITY);
      const min = Utils.toNumber(input.min, CartManager.MIN_QUANTITY);

      // Calculer la nouvelle valeur arrondie au pas
      let next = current + delta;
      next = Utils.roundToStep(next, CartManager.QUANTITY_STEP);
      next = Utils.clamp(next, min, max);
      
      // Mettre à jour l'input avec la valeur formatée
      input.value = Utils.formatNumber(next);
      return;
    }

    // Boutons de suppression dans le panier
    const removeBtn = e.target.closest('.cart-item-remove');
    if (removeBtn) {
      CartManager.removeItem(removeBtn.dataset.productId);
      return;
    }

    // Boutons +/- dans le panier
    const cartQtyAdjustBtn = e.target.closest('.cart-qty-adjust');
    if (cartQtyAdjustBtn) {
      const productId = cartQtyAdjustBtn.dataset.productId;
      const input = document.querySelector(`.cart-item-qty-input[data-product-id="${productId}"]`);
      if (!input) return;

      const delta = Utils.toNumber(cartQtyAdjustBtn.dataset.delta, 0);
      const current = Utils.toNumber(input.value, CartManager.MIN_QUANTITY);
      
      // Calculer la nouvelle valeur arrondie au pas
      let next = current + delta;
      next = Utils.roundToStep(next, CartManager.QUANTITY_STEP);
      next = Utils.clamp(next, CartManager.MIN_QUANTITY, Number.POSITIVE_INFINITY);
      
      // Mettre à jour l'input avec la valeur formatée
      input.value = Utils.formatNumber(next);
      
      // Mettre à jour la quantité avec debounce
      debouncedUpdateQuantity(productId, next);
      return;
    }
  });

  // Écouteur pour la modification manuelle de la quantité dans le panier
  document.body.addEventListener('change', e => {
    const cartQtyInput = e.target.closest('.cart-item-qty-input');
    if (cartQtyInput) {
      const value = Utils.toNumber(cartQtyInput.value, CartManager.MIN_QUANTITY);
      const roundedValue = Utils.roundToStep(value, CartManager.QUANTITY_STEP);
      const finalValue = Utils.clamp(roundedValue, CartManager.MIN_QUANTITY, Number.POSITIVE_INFINITY);
      
      // Mettre à jour l'affichage avec la valeur normalisée
      cartQtyInput.value = Utils.formatNumber(finalValue);
      
      // Mettre à jour le panier
      CartManager.updateItemQuantity(cartQtyInput.dataset.productId, finalValue);
    }
  });

  // Synchronisation multi-onglets avec l'événement storage
  window.addEventListener('storage', e => {
    if (e.key === CartManager.STORAGE_KEY) {
      // Déclencher l'événement cart-updated pour synchroniser l'UI
      const cart = CartManager.getCart();
      window.dispatchEvent(new CustomEvent('cart-updated', { 
        detail: { cart: cart } 
      }));
    }
  });

  // Mettre à jour l'UI lorsque le panier change
  window.addEventListener('cart-updated', () => {
    updateCartBadge();
    // Si nous sommes sur la page panier, nous la re-dessinons
    if (document.getElementById('cart-items-container')) {
      // Vérifier que la fonction renderCartPage existe
      if (typeof renderCartPage === 'function') {
        renderCartPage();
      }
    }
  });

  // Initialisation au chargement de la page
  initCartBadge();

  // Exposer le CartManager globalement si nécessaire pour d'autres scripts
  window.CartManager = CartManager;
});

@php
  $primaryPhone = $siteInfo['phone_primary'] ?? null;
  $secondaryPhone = $siteInfo['phone_secondary'] ?? null;
  $whatsappNumber = $siteInfo['whatsapp_number'] ?? null;
  $openingHours = $siteInfo['opening_hours'] ?? 'Ouvert tous les jours';

  $normalizePhone = function (?string $value): ?string {
      if (! $value) {
          return null;
      }

      $digits = preg_replace('/[^\d+]/', '', $value);

      if (! $digits) {
          return null;
      }

      return $digits;
  };

  $phoneLink = fn (?string $value): ?string => $value ? 'tel:' . $normalizePhone($value) : null;
  $whatsappLink = fn (?string $value): ?string => $value ? 'https://wa.me/' . ltrim($normalizePhone($value), '+') : null;
@endphp

<header class="bg-[#0D2E45] text-white sticky top-0 z-50 shadow-lg">
  <div class="container mx-auto px-4">
    <!-- Top bar: Contact info (desktop only) -->
    <div class="hidden lg:flex justify-between items-center py-2 text-sm border-b border-[#5BA3D0]/30">
      <div class="flex items-center space-x-3 md:space-x-4 flex-wrap">
        @if($primaryPhone)
          <a href="{{ $phoneLink($primaryPhone) }}" class="hover:text-[#5BA3D0] transition whitespace-nowrap">
            <i class="fas fa-phone mr-1"></i>{{ $primaryPhone }}
          </a>
        @endif
        @if($secondaryPhone)
          <a href="{{ $phoneLink($secondaryPhone) }}" class="hover:text-[#5BA3D0] transition whitespace-nowrap">
            <i class="fas fa-phone mr-1"></i>{{ $secondaryPhone }}
          </a>
        @endif
        @if($whatsappNumber)
          <a href="{{ $whatsappLink($whatsappNumber) }}" target="_blank" class="hover:text-[#5BA3D0] transition whitespace-nowrap">
            <i class="fab fa-whatsapp mr-1"></i>WhatsApp
          </a>
        @endif
      </div>
      <div class="flex items-center space-x-2 whitespace-nowrap">
        <i class="fas fa-clock mr-1"></i>
        <span>{{ $openingHours }}</span>
      </div>
    </div>

    <!-- Main header -->
    <div class="flex items-center justify-between py-3 md:py-4">
      <!-- Logo -->
      <a href="/" class="flex items-center space-x-2 flex-shrink-0">
        <!-- Logo Al Maktoum -->
        <img src="{{ asset('assets/images/logo-al-maktoum.svg') }}" alt="Poissonnerie Al Maktoum" class="h-12 md:h-14 w-auto">
        <div class="hidden sm:block">
          <div class="text-lg md:text-xl font-bold leading-tight">POISSONNERIE</div>
          <div class="text-xl md:text-2xl font-bold text-[#5BA3D0] leading-tight" style="font-style: italic;">Al Maktoum</div>
        </div>
      </a>

      <!-- Search bar (desktop) -->
      <div class="hidden md:flex flex-1 mx-8 max-w-xl">
        <form action="/catalogue" method="GET" class="w-full relative">
          <input 
            type="search" 
            name="q"
            placeholder="Rechercher un produit (thiof, dorade, crevettes...)"
            class="w-full px-4 py-2 pr-12 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#5BA3D0]"
            aria-label="Rechercher des produits"
          >
          <button 
            type="submit"
            class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#5BA3D0] hover:bg-[#4A8FBD] px-4 py-1.5 rounded text-white transition"
            aria-label="Lancer la recherche"
          >
            <i class="fas fa-search"></i>
          </button>
        </form>
      </div>

      <!-- Right section: Cart & Mobile menu -->
      <div class="flex items-center space-x-4">
        <!-- Cart widget -->
        <a 
          href="/panier" 
          class="relative bg-[#5BA3D0] hover:bg-[#4A8FBD] px-4 py-2 rounded-lg transition flex items-center space-x-2"
          aria-label="Voir le panier"
        >
          <i class="fas fa-shopping-cart text-lg"></i>
          <span class="hidden sm:inline">Panier</span>
          <span 
            id="cart-badge" 
            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center hidden"
            data-count="0"
          >
            0
          </span>
        </a>

        <!-- Mobile menu button -->
        <button 
          id="mobile-menu-btn"
          class="md:hidden text-white hover:text-[#5BA3D0] transition"
          aria-label="Menu mobile"
          aria-expanded="false"
        >
          <i class="fas fa-bars text-2xl"></i>
        </button>
      </div>
    </div>

    <!-- Mobile search bar -->
    <div class="md:hidden pb-3">
      <form action="/catalogue" method="GET" class="w-full relative">
        <input 
          type="search" 
          name="q"
          placeholder="Rechercher..."
          class="w-full px-4 py-2 pr-12 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#5BA3D0]"
        >
        <button 
          type="submit"
          class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#5BA3D0] hover:bg-[#4A8FBD] px-4 py-1.5 rounded text-white transition"
        >
          <i class="fas fa-search"></i>
        </button>
      </form>
    </div>

    <!-- Mobile menu -->
    <nav id="mobile-menu" class="hidden pb-4">
      <ul class="space-y-2">
        <li><a href="/" class="block py-2 hover:text-[#5BA3D0] transition">Accueil</a></li>
        <li><a href="/catalogue" class="block py-2 hover:text-[#5BA3D0] transition">Catalogue</a></li>
        <li><a href="/panier" class="block py-2 hover:text-[#5BA3D0] transition">Panier</a></li>
      </ul>
    </nav>
  </div>
</header>

<script>
  // Mobile menu toggle with improved accessibility
  document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
      mobileMenuBtn.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        mobileMenu.classList.toggle('hidden');
        this.setAttribute('aria-expanded', !isExpanded);
        
        // Change icon
        const icon = this.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-bars');
          icon.classList.toggle('fa-times');
        }
      });
      
      // Close menu when clicking on a link
      const menuLinks = mobileMenu.querySelectorAll('a');
      menuLinks.forEach(link => {
        link.addEventListener('click', () => {
          mobileMenu.classList.add('hidden');
          mobileMenuBtn.setAttribute('aria-expanded', 'false');
          const icon = mobileMenuBtn.querySelector('i');
          if (icon) {
            icon.classList.add('fa-bars');
            icon.classList.remove('fa-times');
          }
        });
      });
    }
  });

  async function hydrateCartBadgeFromSession() {
    if (typeof fetch === 'undefined') {
      return;
    }

    try {
      const response = await fetch('/api/cart/session', {
        headers: {
          'Accept': 'application/json'
        },
        credentials: 'same-origin'
      });

      if (!response.ok) {
        return;
      }

      const data = await response.json();
      const badge = document.getElementById('cart-badge');
      if (!badge) {
        return;
      }

      const count = data?.totals?.items_count ?? 0;

      badge.dataset.count = count;
      badge.textContent = count;

      if (count > 0) {
        badge.classList.remove('hidden');
      }
    } catch (error) {
      console.debug('Cannot hydrate cart badge', error);
    }
  }

  document.addEventListener('DOMContentLoaded', hydrateCartBadgeFromSession);
</script>

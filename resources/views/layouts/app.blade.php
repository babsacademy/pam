<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  
  <!-- SEO Meta Tags -->
  <title>@yield('title', 'Poissonnerie Al Maktoum - L\'expérience et la qualité font la différence')</title>
  <meta name="description" content="@yield('description', 'Poissonnerie Al Maktoum - Poissons et fruits de mer frais. Contactez-nous au '.($siteInfo['phone_primary'] ?? ''))">
  <meta name="keywords" content="@yield('keywords', 'poissonnerie, al maktoum, poisson frais, fruits de mer, mauritanie, thiof, dorade, crevettes')">
  <meta name="author" content="Poissonnerie Al Maktoum">
  <meta name="robots" content="index, follow">
  <meta name="language" content="French">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="geo.region" content="MR">
  <meta name="geo.placename" content="{{ $siteInfo['physical_address'] ?? 'Nouakchott, Mauritanie' }}">
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title', 'Poissonnerie Al Maktoum - L\'expérience et la qualité font la différence')">
  <meta property="og:description" content="@yield('description', 'Poissons et fruits de mer frais. L\'expérience et la qualité font la différence.')">
  <meta property="og:image" content="{{ asset('assets/images/logo-al-maktoum.svg') }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:site_name" content="Poissonnerie Al Maktoum">
  <meta property="og:locale" content="fr_FR">
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', 'Poissonnerie Al Maktoum')">
  <meta name="twitter:description" content="@yield('description', 'Poissons et fruits de mer frais.')">
  <meta name="twitter:image" content="{{ asset('assets/images/logo-al-maktoum.svg') }}">
  
  <!-- Theme Color -->
  <meta name="theme-color" content="#0D2E45">
  
  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Store",
    "name": "Poissonnerie Al Maktoum",
    "description": "Poissonnerie Al Maktoum - L'expérience et la qualité font la différence. Poissons et fruits de mer frais en Mauritanie.",
    "url": "{{ url('/') }}",
    "logo": "{{ url('assets/images/logo-al-maktoum.svg') }}",
    "address": {
      "@@type": "PostalAddress",
      "addressCountry": "MR",
      "addressLocality": "Mauritanie"
    },
    "contactPoint": {
      "@@type": "ContactPoint",
      "telephone": "{{ $siteInfo['phone_primary'] ?? '' }}",
      "contactType": "Customer Service",
      "availableLanguage": "French"
    },
    "priceRange": "$$",
    "servesCuisine": "Poissons et fruits de mer",
    "openingHours": "{{ $siteInfo['opening_hours'] ?? 'Mo-Su 07:00-21:00' }}"
  }
  </script>
  
  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Alpine.js for interactivity -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.ico') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
  <link rel="manifest" href="{{ asset('site.webmanifest') }}">
  
  <!-- Canonical URL -->
  <link rel="canonical" href="{{ url()->current() }}">
  
  <!-- Preconnect for performance -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net">
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
  <link rel="preconnect" href="https://cdn.tailwindcss.com">
  <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  
  <style>
    /* Custom animations */
    @keyframes slide-up {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .animate-slide-up {
      animation: slide-up 0.6s ease-out forwards;
    }
    
    /* Line clamp utility */
    .line-clamp-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    
    .line-clamp-3 {
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
  </style>
</head>
<body class="bg-gray-50">
  
  @include('partials.header')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')

  <!-- Toast Notification Container -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2"></div>

  <!-- Custom JavaScript -->
  <script src="{{ asset('js/cart.js') }}"></script>
  
  @stack('scripts')
</body>

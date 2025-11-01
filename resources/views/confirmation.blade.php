@extends('layouts.app')

@section('title', 'Commande Confirmée - Poissonnerie Al Maktoum')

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
      <div class="w-12 h-0.5 bg-green-500"></div>
      <div class="flex items-center">
        <div class="bg-green-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">
          <i class="fas fa-check text-sm"></i>
        </div>
        <span class="ml-2 text-sm font-medium text-gray-700 hidden sm:inline">Commande</span>
      </div>
      <div class="w-12 h-0.5 bg-green-500"></div>
      <div class="flex items-center">
        <div class="bg-green-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">✓</div>
        <span class="ml-2 text-sm font-medium text-green-600 hidden sm:inline">Confirmation</span>
      </div>
    </div>
  </div>
</div>

<div class="container mx-auto px-4 py-12">
  <div class="max-w-2xl mx-auto">
    <!-- Success Icon -->
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-green-100 mb-6">
        <i class="fas fa-check text-5xl text-green-600"></i>
      </div>
      <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Commande Confirmée !</h1>
      <p class="text-lg text-gray-600">Merci pour votre confiance, Poissonnerie Al Maktoum</p>
    </div>

    <!-- Order Details -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-xl font-bold text-gray-800 mb-4">Détails de votre commande</h2>
      <div class="space-y-3">
        <div class="flex justify-between">
          <span class="text-gray-600">Numéro de commande:</span>
          <span class="font-medium text-gray-800">ORD-20251026-001</span>
        </div>
        <div class="flex justify-between">
          <span class="text-gray-600">Date:</span>
          <span class="font-medium text-gray-800">{{ date('d/m/Y H:i') }}</span>
        </div>
        <div class="flex justify-between border-t pt-3">
          <span class="text-gray-600">Total:</span>
          <span class="font-bold text-lg text-[#0D2E45]">2 250 F CFA</span>
        </div>
      </div>
    </div>

    <!-- Next Steps -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
      <h3 class="font-bold text-blue-900 mb-3">Prochaines étapes</h3>
      <ul class="space-y-2 text-blue-800 text-sm">
        <li class="flex items-start">
          <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
          <span>Vous recevrez un SMS de confirmation sous peu</span>
        </li>
        <li class="flex items-start">
          <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
          <span>Votre commande sera préparée dans environ 1 heure</span>
        </li>
        <li class="flex items-start">
          <i class="fas fa-check-circle text-blue-500 mr-2 mt-1"></i>
          <span>Nous vous contacterons pour la livraison</span>
        </li>
      </ul>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-4">
      <a href="/" class="flex-1 bg-[#0D2E45] hover:bg-[#081A28] text-white font-bold py-3 px-6 rounded-lg transition text-center">
        Retour à l'accueil
      </a>
      <button onclick="window.print()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-6 rounded-lg transition">
        <i class="fas fa-print mr-2"></i>Imprimer
      </button>
    </div>
  </div>
</div>
@endsection

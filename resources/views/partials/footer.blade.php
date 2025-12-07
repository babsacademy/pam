@php
  $primaryPhone = $siteInfo['phone_primary'] ?? null;
  $secondaryPhone = $siteInfo['phone_secondary'] ?? null;
  $whatsappNumber = $siteInfo['whatsapp_number'] ?? null;
  $contactEmail = $siteInfo['contact_email'] ?? null;
  $physicalAddress = $siteInfo['physical_address'] ?? 'Nouakchott, Mauritanie';
  $openingHours = $siteInfo['opening_hours'] ?? 'Tous les jours : 7h00 - 21h00';
  $facebookUrl = $siteInfo['facebook_url'] ?? null;
  $instagramUrl = $siteInfo['instagram_url'] ?? null;

  $normalizePhone = function (?string $value): ?string {
      if (! $value) {
          return null;
      }

      $digits = preg_replace('/[^\d+]/', '', $value);

      return $digits ?: null;
  };

  $phoneLink = fn (?string $value): ?string => $value ? 'tel:' . $normalizePhone($value) : null;
  $whatsappLink = fn (?string $value): ?string => $value ? 'https://wa.me/' . ltrim($normalizePhone($value), '+') : null;
@endphp

<footer class="bg-[#0D2E45] text-white mt-16">
  <div class="container mx-auto px-4 py-8 md:py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

      <!-- À propos -->
      <div>
        <h3 class="text-lg font-bold mb-4 border-b-2 border-[#5BA3D0] inline-block pb-1">
          À propos
        </h3>
        <p class="text-sm text-gray-300 leading-relaxed">
          Poissonnerie Al Maktoum, votre poissonnerie de confiance.
          L'expérience et la qualité font la différence.
        </p>
        <div class="mt-4">
          <img
            src="{{ asset('assets/images/logo-al-maktoum.svg') }}"
            alt="Poissonnerie Al Maktoum"
            class="h-16 w-auto opacity-90"
          >
        </div>
      </div>

      <!-- Liens rapides -->
      <div>
        <h3 class="text-lg font-bold mb-4 border-b-2 border-[#5BA3D0] inline-block pb-1">
          Liens rapides
        </h3>
        <ul class="space-y-2 text-sm">
          <li><a href="/" class="hover:text-[#5BA3D0] transition flex items-center">
            <i class="fas fa-chevron-right text-xs mr-2"></i>Accueil
          </a></li>
          <li><a href="/catalogue" class="hover:text-[#5BA3D0] transition flex items-center">
            <i class="fas fa-chevron-right text-xs mr-2"></i>Catalogue produits
          </a></li>
          <li><a href="/catalogue?fresh=1" class="hover:text-[#5BA3D0] transition flex items-center">
            <i class="fas fa-chevron-right text-xs mr-2"></i>Frais du jour
          </a></li>
          <li><a href="/panier" class="hover:text-[#5BA3D0] transition flex items-center">
            <i class="fas fa-chevron-right text-xs mr-2"></i>Mon panier
          </a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h3 class="text-lg font-bold mb-4 border-b-2 border-[#5BA3D0] inline-block pb-1">
          Nous contacter
        </h3>
        <ul class="space-y-3 text-sm">
          <li class="flex items-start">
            <i class="fas fa-map-marker-alt text-[#5BA3D0] mt-1 mr-3 flex-shrink-0"></i>
            <span>{{ $physicalAddress }}</span>
          </li>
          @if($primaryPhone)
            <li>
              <a href="{{ $phoneLink($primaryPhone) }}" class="hover:text-[#5BA3D0] transition flex items-center">
                <i class="fas fa-phone text-[#5BA3D0] mr-3"></i>
                {{ $primaryPhone }}
              </a>
            </li>
          @endif
          @if($secondaryPhone)
            <li>
              <a href="{{ $phoneLink($secondaryPhone) }}" class="hover:text-[#5BA3D0] transition flex items-center">
                <i class="fas fa-phone text-[#5BA3D0] mr-3"></i>
                {{ $secondaryPhone }}
              </a>
            </li>
          @endif
          @if($whatsappNumber)
            <li>
              <a href="{{ $whatsappLink($whatsappNumber) }}" target="_blank" class="hover:text-[#5BA3D0] transition flex items-center">
                <i class="fab fa-whatsapp text-[#5BA3D0] mr-3"></i>
                WhatsApp: {{ $whatsappNumber }}
              </a>
            </li>
          @endif
          @if($contactEmail)
            <li>
              <a href="mailto:{{ $contactEmail }}" class="hover:text-[#5BA3D0] transition flex items-center">
                <i class="fas fa-envelope text-[#5BA3D0] mr-3"></i>
                {{ $contactEmail }}
              </a>
            </li>
          @endif
        </ul>
      </div>

      <!-- Horaires & Réseaux -->
      <div>
        <h3 class="text-lg font-bold mb-4 border-b-2 border-[#5BA3D0] inline-block pb-1">
          Horaires
        </h3>
        <ul class="space-y-2 text-sm mb-6">
          <li class="flex flex-col sm:flex-row sm:justify-between gap-1">
            <span class="font-medium">Horaires:</span>
            <span>{{ $openingHours }}</span>
          </li>
        </ul>

        <!-- Social Media -->
        <div class="flex space-x-3">
          @if($facebookUrl)
            <a href="{{ $facebookUrl }}" target="_blank" class="bg-[#5BA3D0] hover:bg-[#4A8FBD] w-10 h-10 rounded-full flex items-center justify-center transition" aria-label="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
          @endif
          @if($whatsappNumber)
            <a href="{{ $whatsappLink($whatsappNumber) }}" target="_blank" class="bg-[#5BA3D0] hover:bg-[#4A8FBD] w-10 h-10 rounded-full flex items-center justify-center transition" aria-label="WhatsApp">
              <i class="fab fa-whatsapp"></i>
            </a>
          @endif
          @if($instagramUrl)
            <a href="{{ $instagramUrl }}" target="_blank" class="bg-[#5BA3D0] hover:bg-[#4A8FBD] w-10 h-10 rounded-full flex items-center justify-center transition" aria-label="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
          @endif
        </div>
      </div>
    </div>

    <!-- Newsletter -->
    <div class="mt-8">
      @include('components.newsletter-form')
    </div>

    <!-- Bottom bar -->
    <div class="border-t border-[#5BA3D0]/30 mt-8 pt-6 text-center text-sm text-gray-300">
      <p>&copy; {{ date('Y') }} Poissonnerie Al Maktoum. Tous droits réservés.</p>
      <p class="mt-2 italic">"L'expérience et la qualité font la différence"</p>
    </div>
  </div>
</footer>

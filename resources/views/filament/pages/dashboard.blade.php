<x-filament-panels::page>
    {{-- En-tête personnalisé --}}
    <div class="mb-6">
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <h1 class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white">
                    🐟 Tableau de Bord
                </h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Bienvenue sur votre espace d'administration - Poissonnerie Al Maktoum
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                    📅 {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }} • 
                    🕐 {{ now()->format('H:i') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Barre d'actions rapides --}}
    <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
        <a href="{{ route('filament.admin.resources.products.index') }}" 
           class="flex items-center gap-3 rounded-lg bg-blue-50 p-4 transition hover:bg-blue-100 dark:bg-blue-950 dark:hover:bg-blue-900">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-500">
                <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                </svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Gérer les Produits</div>
                <div class="text-xs text-gray-500">Catalogue complet</div>
            </div>
        </a>

        <a href="{{ route('filament.admin.resources.orders.index') }}" 
           class="flex items-center gap-3 rounded-lg bg-green-50 p-4 transition hover:bg-green-100 dark:bg-green-950 dark:hover:bg-green-900">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-500">
                <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Voir les Commandes</div>
                <div class="text-xs text-gray-500">Gestion des ventes</div>
            </div>
        </a>

        <a href="{{ route('filament.admin.resources.categories.index') }}" 
           class="flex items-center gap-3 rounded-lg bg-purple-50 p-4 transition hover:bg-purple-100 dark:bg-purple-950 dark:hover:bg-purple-900">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-500">
                <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Catégories</div>
                <div class="text-xs text-gray-500">Organisation</div>
            </div>
        </a>

        <a href="{{ route('filament.admin.resources.delivery-zones.index') }}" 
           class="flex items-center gap-3 rounded-lg bg-orange-50 p-4 transition hover:bg-orange-100 dark:bg-orange-950 dark:hover:bg-orange-900">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-500">
                <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                </svg>
            </div>
            <div>
                <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Zones de Livraison</div>
                <div class="text-xs text-gray-500">Configuration</div>
            </div>
        </a>
    </div>

    {{-- Widgets --}}
    <x-filament-widgets::widgets
        :widgets="$this->getVisibleWidgets()"
        :columns="$this->getColumns()"
    />
</x-filament-panels::page>

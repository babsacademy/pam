<?php
/**
 * Script de vérification Filament pour Poissonnerie Al Maktoum
 * Vérifie que tous les modèles, ressources, pages et widgets existent
 */

$baseDir = __DIR__;
$errors = [];
$warnings = [];
$success = [];

echo "🔍 VÉRIFICATION DU SYSTÈME AL MAKTOUM\n";
echo str_repeat("=", 60) . "\n\n";

// ============================================================================
// 1. VÉRIFICATION DES MODÈLES
// ============================================================================
echo "📦 1. VÉRIFICATION DES MODÈLES\n";
echo str_repeat("-", 60) . "\n";

$models = [
    'User' => 'app/Models/User.php',
    'Category' => 'app/Models/Category.php',
    'Product' => 'app/Models/Product.php',
    'ProductImage' => 'app/Models/ProductImage.php',
    'Order' => 'app/Models/Order.php',
    'OrderItem' => 'app/Models/OrderItem.php',
    'DeliveryZone' => 'app/Models/DeliveryZone.php',
    'SiteSetting' => 'app/Models/SiteSetting.php',
];

foreach ($models as $model => $path) {
    $fullPath = $baseDir . '/' . $path;
    if (file_exists($fullPath)) {
        echo "✅ $model : OK\n";
        $success[] = "Modèle $model trouvé";
    } else {
        echo "❌ $model : MANQUANT\n";
        $errors[] = "Modèle $model non trouvé à $path";
    }
}

echo "\n";

// ============================================================================
// 2. VÉRIFICATION DES RESSOURCES FILAMENT
// ============================================================================
echo "📂 2. VÉRIFICATION DES RESSOURCES FILAMENT\n";
echo str_repeat("-", 60) . "\n";

$resources = [
    'CategoryResource' => 'app/Filament/Resources/Categories/CategoryResource.php',
    'ProductResource' => 'app/Filament/Resources/Products/ProductResource.php',
    'OrderResource' => 'app/Filament/Resources/Orders/OrderResource.php',
    'DeliveryZoneResource' => 'app/Filament/Resources/DeliveryZones/DeliveryZoneResource.php',
    'SiteSettingResource' => 'app/Filament/Resources/SiteSettings/SiteSettingResource.php',
];

foreach ($resources as $resource => $path) {
    $fullPath = $baseDir . '/' . $path;
    if (file_exists($fullPath)) {
        echo "✅ $resource : OK\n";
        $success[] = "Ressource $resource trouvée";
    } else {
        echo "❌ $resource : MANQUANT\n";
        $errors[] = "Ressource $resource non trouvée à $path";
    }
}

echo "\n";

// ============================================================================
// 3. VÉRIFICATION DES PAGES DES RESSOURCES
// ============================================================================
echo "📄 3. VÉRIFICATION DES PAGES DES RESSOURCES\n";
echo str_repeat("-", 60) . "\n";

$pages = [
    // Category Pages
    'ListCategories' => 'app/Filament/Resources/Categories/Pages/ListCategories.php',
    'CreateCategory' => 'app/Filament/Resources/Categories/Pages/CreateCategory.php',
    'EditCategory' => 'app/Filament/Resources/Categories/Pages/EditCategory.php',
    'ViewCategory' => 'app/Filament/Resources/Categories/Pages/ViewCategory.php',
    
    // Product Pages
    'ListProducts' => 'app/Filament/Resources/Products/Pages/ListProducts.php',
    'CreateProduct' => 'app/Filament/Resources/Products/Pages/CreateProduct.php',
    'EditProduct' => 'app/Filament/Resources/Products/Pages/EditProduct.php',
    
    // Order Pages
    'ListOrders' => 'app/Filament/Resources/Orders/Pages/ListOrders.php',
    'CreateOrder' => 'app/Filament/Resources/Orders/Pages/CreateOrder.php',
    'EditOrder' => 'app/Filament/Resources/Orders/Pages/EditOrder.php',
    'ViewOrder' => 'app/Filament/Resources/Orders/Pages/ViewOrder.php',
    
    // DeliveryZone Pages
    'ListDeliveryZones' => 'app/Filament/Resources/DeliveryZones/Pages/ListDeliveryZones.php',
    'CreateDeliveryZone' => 'app/Filament/Resources/DeliveryZones/Pages/CreateDeliveryZone.php',
    'EditDeliveryZone' => 'app/Filament/Resources/DeliveryZones/Pages/EditDeliveryZone.php',
    
    // SiteSetting Pages
    'ListSiteSettings' => 'app/Filament/Resources/SiteSettings/Pages/ListSiteSettings.php',
    'EditSiteSetting' => 'app/Filament/Resources/SiteSettings/Pages/EditSiteSetting.php',
];

foreach ($pages as $page => $path) {
    $fullPath = $baseDir . '/' . $path;
    if (file_exists($fullPath)) {
        echo "✅ $page : OK\n";
        $success[] = "Page $page trouvée";
    } else {
        echo "❌ $page : MANQUANT\n";
        $errors[] = "Page $page non trouvée à $path";
    }
}

echo "\n";

// ============================================================================
// 4. VÉRIFICATION DES SCHEMAS (FORMULAIRES)
// ============================================================================
echo "📝 4. VÉRIFICATION DES SCHEMAS\n";
echo str_repeat("-", 60) . "\n";

$schemas = [
    'CategoryForm' => 'app/Filament/Resources/Categories/Schemas/CategoryForm.php',
    'CategoryInfolist' => 'app/Filament/Resources/Categories/Schemas/CategoryInfolist.php',
    'ProductForm' => 'app/Filament/Resources/Products/Schemas/ProductForm.php',
    'OrderForm' => 'app/Filament/Resources/Orders/Schemas/OrderForm.php',
    'DeliveryZoneForm' => 'app/Filament/Resources/DeliveryZones/Schemas/DeliveryZoneForm.php',
    'SiteSettingForm' => 'app/Filament/Resources/SiteSettings/Schemas/SiteSettingForm.php',
];

foreach ($schemas as $schema => $path) {
    $fullPath = $baseDir . '/' . $path;
    if (file_exists($fullPath)) {
        echo "✅ $schema : OK\n";
        $success[] = "Schema $schema trouvé";
    } else {
        echo "❌ $schema : MANQUANT\n";
        $errors[] = "Schema $schema non trouvé à $path";
    }
}

echo "\n";

// ============================================================================
// 5. VÉRIFICATION DES TABLES
// ============================================================================
echo "📊 5. VÉRIFICATION DES TABLES\n";
echo str_repeat("-", 60) . "\n";

$tables = [
    'CategoriesTable' => 'app/Filament/Resources/Categories/Tables/CategoriesTable.php',
    'ProductsTable' => 'app/Filament/Resources/Products/Tables/ProductsTable.php',
    'OrdersTable' => 'app/Filament/Resources/Orders/Tables/OrdersTable.php',
    'DeliveryZonesTable' => 'app/Filament/Resources/DeliveryZones/Tables/DeliveryZonesTable.php',
    'SiteSettingsTable' => 'app/Filament/Resources/SiteSettings/Tables/SiteSettingsTable.php',
];

foreach ($tables as $table => $path) {
    $fullPath = $baseDir . '/' . $path;
    if (file_exists($fullPath)) {
        echo "✅ $table : OK\n";
        $success[] = "Table $table trouvée";
    } else {
        echo "❌ $table : MANQUANT\n";
        $errors[] = "Table $table non trouvée à $path";
    }
}

echo "\n";

// ============================================================================
// 6. VÉRIFICATION DES WIDGETS
// ============================================================================
echo "📈 6. VÉRIFICATION DES WIDGETS\n";
echo str_repeat("-", 60) . "\n";

$widgets = [
    'SalesOverviewWidget' => 'app/Filament/Widgets/SalesOverviewWidget.php',
    'OrdersStatsWidget' => 'app/Filament/Widgets/OrdersStatsWidget.php',
    'ProductsStatsWidget' => 'app/Filament/Widgets/ProductsStatsWidget.php',
    'RecentOrdersWidget' => 'app/Filament/Widgets/RecentOrdersWidget.php',
    'SalesChartWidget' => 'app/Filament/Widgets/SalesChartWidget.php',
    'TopProductsWidget' => 'app/Filament/Widgets/TopProductsWidget.php',
];

foreach ($widgets as $widget => $path) {
    $fullPath = $baseDir . '/' . $path;
    if (file_exists($fullPath)) {
        echo "✅ $widget : OK\n";
        $success[] = "Widget $widget trouvé";
    } else {
        echo "❌ $widget : MANQUANT\n";
        $errors[] = "Widget $widget non trouvé à $path";
    }
}

echo "\n";

// ============================================================================
// 7. VÉRIFICATION DU DASHBOARD
// ============================================================================
echo "🏠 7. VÉRIFICATION DU DASHBOARD\n";
echo str_repeat("-", 60) . "\n";

$dashboardPath = 'app/Filament/Pages/Dashboard.php';
$fullPath = $baseDir . '/' . $dashboardPath;
if (file_exists($fullPath)) {
    echo "✅ Dashboard personnalisé : OK\n";
    $success[] = "Dashboard personnalisé trouvé";
} else {
    echo "❌ Dashboard personnalisé : MANQUANT\n";
    $errors[] = "Dashboard personnalisé non trouvé à $dashboardPath";
}

echo "\n";

// ============================================================================
// 8. VÉRIFICATION DU PANEL PROVIDER
// ============================================================================
echo "⚙️ 8. VÉRIFICATION DU PANEL PROVIDER\n";
echo str_repeat("-", 60) . "\n";

$panelProviderPath = 'app/Providers/Filament/AdminPanelProvider.php';
$fullPath = $baseDir . '/' . $panelProviderPath;
if (file_exists($fullPath)) {
    echo "✅ AdminPanelProvider : OK\n";
    $success[] = "AdminPanelProvider trouvé";
} else {
    echo "❌ AdminPanelProvider : MANQUANT\n";
    $errors[] = "AdminPanelProvider non trouvé à $panelProviderPath";
}

echo "\n";

// ============================================================================
// 9. VÉRIFICATION DES MIGRATIONS
// ============================================================================
echo "🗄️ 9. VÉRIFICATION DES MIGRATIONS\n";
echo str_repeat("-", 60) . "\n";

$migrations = [
    '0001_01_01_000000_create_users_table.php',
    '0001_01_01_000001_create_cache_table.php',
    '0001_01_01_000002_create_jobs_table.php',
    '2025_10_26_205912_create_categories_table.php',
    '2025_10_26_205936_create_products_table.php',
    '2025_10_26_211043_create_orders_table.php',
    '2025_10_26_211603_create_order_items_table.php',
    '2025_10_26_233518_create_delivery_zones_table.php',
    '2025_10_27_000000_create_site_settings_table.php',
    '2025_10_27_010000_create_product_images_table.php',
    '2025_10_28_094828_create_media_table.php',
    '2025_10_28_130000_add_contact_fields_to_site_settings_table.php',
];

$migrationsDir = $baseDir . '/database/migrations/';
foreach ($migrations as $migration) {
    $fullPath = $migrationsDir . $migration;
    if (file_exists($fullPath)) {
        echo "✅ $migration : OK\n";
        $success[] = "Migration $migration trouvée";
    } else {
        echo "❌ $migration : MANQUANT\n";
        $errors[] = "Migration $migration non trouvée";
    }
}

echo "\n";

// ============================================================================
// RAPPORT FINAL
// ============================================================================
echo "\n";
echo str_repeat("=", 60) . "\n";
echo "📊 RAPPORT FINAL\n";
echo str_repeat("=", 60) . "\n\n";

$totalChecks = count($success) + count($errors) + count($warnings);
$successCount = count($success);
$errorCount = count($errors);
$warningCount = count($warnings);

echo "✅ Succès : $successCount\n";
echo "❌ Erreurs : $errorCount\n";
echo "⚠️  Avertissements : $warningCount\n";
echo "📊 Total vérifié : $totalChecks éléments\n\n";

if ($errorCount > 0) {
    echo "❌ ERREURS DÉTECTÉES :\n";
    foreach ($errors as $error) {
        echo "   • $error\n";
    }
    echo "\n";
}

if ($warningCount > 0) {
    echo "⚠️  AVERTISSEMENTS :\n";
    foreach ($warnings as $warning) {
        echo "   • $warning\n";
    }
    echo "\n";
}

if ($errorCount === 0 && $warningCount === 0) {
    echo "✅ ✅ ✅ TOUT EST PARFAIT ! ✅ ✅ ✅\n\n";
    echo "🎉 Le système est complet et prêt à fonctionner !\n";
    echo "📂 Toutes les ressources sont présentes dans le tableau de bord.\n";
    echo "🔧 Aucun fichier manquant détecté.\n";
} else {
    echo "⚠️  ATTENTION : Des problèmes ont été détectés.\n";
    echo "Veuillez corriger les erreurs ci-dessus.\n";
}

echo "\n";
echo str_repeat("=", 60) . "\n";
echo "Vérification terminée le " . date('d/m/Y à H:i:s') . "\n";
echo str_repeat("=", 60) . "\n";

// Code de sortie
exit($errorCount > 0 ? 1 : 0);

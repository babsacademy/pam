# 🐟 Poissonnerie Al Maktoum - Site Web

Site web adapté pour la **Poissonnerie Al Maktoum** avec la devise : *"L'expérience et la qualité font la différence"*

## 📞 Informations de Contact

- **Téléphone 1** : (+221) 78 454 43 43
- **Téléphone 2** : (+221) 78 454 42 42
- **WhatsApp** : +221 78 454 43 43
- **Localisation** : Mauritanie
- **Horaires** : Ouvert tous les jours

## 🎨 Charte Graphique

### Couleurs Principales
- **Bleu Marine Foncé** : `#0D2E45` (Couleur primaire)
- **Bleu Ciel** : `#5BA3D0` (Couleur secondaire / Boutons)
- **Or/Jaune** : `#FFD700` (Accents et badges)
- **Bleu Marine Très Foncé** : `#081A28` (Hover states)
- **Bleu Ciel Foncé** : `#4A8FBD` (Hover secondaire)

### Logo
Le logo Al Maktoum a été créé en SVG avec :
- Un cercle avec pêcheur en silhouette sur une barque
- Horizon bleu ciel représentant la mer
- Texte "POISSONNERIE" en arc
- "Al Maktoum" en style cursive
- Fichier : `/assets/images/logo-al-maktoum.svg`

## 🔧 Fichiers Modifiés

### 1. **Charte Graphique & Styles**
- ✅ `css/style.css` - Variables CSS mises à jour avec la palette Al Maktoum
- ✅ `assets/images/logo-al-maktoum.svg` - Logo créé

### 2. **Composants Réutilisables**
- ✅ `partials/header.html` - Header avec :
  - Logo Al Maktoum
  - Numéros de téléphone réels
  - Couleurs de la charte
  - Menu responsive optimisé
  
- ✅ `partials/footer.html` - Footer avec :
  - Informations de contact correctes
  - Réseaux sociaux (Facebook, Instagram, WhatsApp, TikTok, YouTube)
  - Slogan "L'expérience et la qualité font la différence"
  
- ✅ `components/product-card.html` - Cartes produits avec couleurs Al Maktoum

### 3. **Pages Principales**
- ✅ `index.html` - Page d'accueil avec :
  - Hero section personnalisé
  - Slogan Al Maktoum
  - Couleurs adaptées
  - SEO optimisé pour Al Maktoum
  
- ✅ `catalogue.html` - Page catalogue avec :
  - Filtres aux couleurs Al Maktoum
  - Système de tri responsive
  - Layout adaptatif mobile/tablette/desktop

## 📱 Responsivité

Le site est **100% responsive** avec des breakpoints optimisés :

### Mobile (< 640px)
- Menu hamburger fonctionnel
- Barre de recherche pleine largeur
- Cartes produits en une colonne
- Filtres repliables
- Boutons tactiles de 44px minimum

### Tablette (640px - 1024px)
- Layout à 2 colonnes pour les produits
- Navigation simplifiée
- Espacement adapté

### Desktop (> 1024px)
- Layout complet avec sidebar
- Navigation horizontale
- Grille 3-4 colonnes pour les produits
- Tous les éléments visibles

## 🚀 Installation & Test

### Option 1 : Serveur HTTP Simple (Python)
```bash
cd "c:/Users/DELL/Documents/Lab/Projets Client/poiss/code_sandbox_light_529e277c_1761503396"
python -m http.server 8000
```

Puis ouvrir : http://localhost:8000

### Option 2 : Serveur PHP
```bash
cd "c:/Users/DELL/Documents/Lab/Projets Client/poiss/code_sandbox_light_529e277c_1761503396"
php -S localhost:8000
```

### Option 3 : Live Server (VS Code)
1. Installer l'extension "Live Server"
2. Clic droit sur `index.html` → "Open with Live Server"

## ✅ Points Clés de l'Adaptation

### Design
- ✅ Logo personnalisé Al Maktoum (SVG)
- ✅ Palette de couleurs bleu marine + bleu ciel
- ✅ Typographie cohérente
- ✅ Slogan intégré partout

### Contenu
- ✅ Informations de contact réelles
- ✅ Numéros de téléphone corrects
- ✅ Localisation (Mauritanie)
- ✅ Horaires d'ouverture
- ✅ Meta tags SEO adaptés

### Technique
- ✅ CSS personnalisé avec variables
- ✅ Responsive design complet
- ✅ Compatibilité cross-browser
- ✅ Warnings CSS corrigés (line-clamp)
- ✅ Accessibilité (ARIA labels)

### Fonctionnalités
- ✅ Menu mobile fonctionnel
- ✅ Système de filtres
- ✅ Panier (localStorage)
- ✅ Stepper quantités (0.25 kg)
- ✅ Animations fluides

## 📋 Tests à Effectuer

### Mobile
- [ ] Ouvrir le site sur smartphone
- [ ] Tester le menu hamburger
- [ ] Vérifier la barre de recherche
- [ ] Tester l'ajout au panier
- [ ] Vérifier le scroll horizontal (prix du jour)

### Tablette
- [ ] Layout 2 colonnes produits
- [ ] Navigation claire
- [ ] Filtres accessibles

### Desktop
- [ ] Tous les éléments visibles
- [ ] Navigation horizontale
- [ ] Sidebar fixe
- [ ] Grille produits 3-4 colonnes

## 🔄 Prochaines Étapes (Backend Laravel)

1. **Installer Laravel**
   ```bash
   composer create-project laravel/laravel poissonnerie-almaktoum
   ```

2. **Créer les migrations** pour :
   - Products (produits)
   - Categories (catégories)
   - Orders (commandes)
   - OrderItems (lignes de commande)

3. **Convertir les templates en Blade**
   - Créer `resources/views/layouts/app.blade.php`
   - Convertir les partials en composants Blade
   - Remplacer localStorage par sessions Laravel

4. **Implémenter les fonctionnalités**
   - Authentification admin
   - Gestion CRUD produits
   - Système de commandes
   - Paiement (Mobile Money, Cash)

## 📞 Support Technique

Pour toute question sur ce template :
- Consulter `INTEGRATION_GUIDE.md` pour la conversion Laravel
- Consulter `README.md` pour la documentation originale

---

**Poissonnerie Al Maktoum**  
*L'expérience et la qualité font la différence*

🐟 **Contactez-nous** :  
📱 78 454 43 43 / 78 454 42 42  
💬 WhatsApp disponible

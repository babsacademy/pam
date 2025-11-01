# 📸 Guide Utilisateur - Upload et Gestion des Images

## Poissonnerie Al Maktoum - Dashboard Filament

---

## 🎯 Objectif

Ce guide explique comment uploader et gérer les images des produits depuis le dashboard Filament pour qu'elles s'affichent automatiquement sur le site web.

---

## 🚀 Comment Uploader des Images

### Étape 1 : Accéder au Dashboard

1. Ouvrir votre navigateur
2. Aller sur : `http://votre-domaine.com/admin`
3. Se connecter avec vos identifiants

### Étape 2 : Créer ou Éditer un Produit

#### Pour Créer un Nouveau Produit :
1. Dans le menu latéral, cliquer sur **"Catalogue"**
2. Cliquer sur **"Produits"**
3. Cliquer sur le bouton **"Créer"** en haut à droite
4. Remplir les informations du produit

#### Pour Éditer un Produit Existant :
1. Dans le menu latéral, cliquer sur **"Catalogue"**
2. Cliquer sur **"Produits"**
3. Cliquer sur l'icône **crayon** ✏️ du produit à modifier

### Étape 3 : Uploader l'Image Principale

1. Faire défiler jusqu'à la section **"Image principale"**
2. Cliquer sur la zone de drop ou cliquer pour sélectionner un fichier
3. Choisir une image de votre ordinateur
4. Attendre que l'upload soit terminé (aperçu visible)

**Recommandations pour l'image principale** :
- ✅ Format recommandé : JPG, PNG ou WebP
- ✅ Ratio recommandé : 3:2 (ex: 1200x800px)
- ✅ Taille max : 2 Mo
- ✅ Qualité : Haute résolution pour un meilleur rendu

### Étape 4 : Uploader des Images de Galerie (Optionnel)

1. Faire défiler jusqu'à la section **"Galerie photos"**
2. Cliquer sur la zone ou sélectionner plusieurs fichiers
3. Vous pouvez uploader jusqu'à 10 images
4. **Réorganiser** : Glisser-déposer les images pour changer l'ordre

**Recommandations pour la galerie** :
- ✅ Montrer le produit sous différents angles
- ✅ Photos de détails (texture, fraîcheur, coupe)
- ✅ Photos en situation (sur glace, emballé, etc.)

### Étape 5 : Sauvegarder

1. Remplir tous les champs obligatoires (nom, catégorie, prix, etc.)
2. Cliquer sur **"Créer"** ou **"Sauvegarder"** en haut à droite
3. ✅ Les images sont automatiquement traitées et optimisées

---

## 🖼️ Où Apparaissent les Images ?

### 1. Page Catalogue
- **Image principale** : Affichée dans la carte produit
- **Taille** : Format optimisé "medium" (720x480px)
- **Badges** : Catégorie, "Frais du jour", "Stock limité"

### 2. Page Détail Produit
- **Grande image** : Affichage principal de l'image
- **Galerie** : Toutes les images dans une galerie interactive
- **Navigation** : Boutons précédent/suivant, miniatures cliquables

### 3. Dashboard Filament
- **Tableau** : Miniature "thumb" (300x300px)
- **Formulaire** : Aperçu des images uploadées

---

## 🔄 Traitement Automatique des Images

Quand vous uploadez une image, le système crée automatiquement 3 versions :

| Version | Taille | Usage |
|---------|--------|-------|
| **thumb** | 300x300px | Miniatures (tableau admin) |
| **medium** | 720x480px | Cartes produits (catalogue) |
| **large** | 1280x720px | Galerie (page détail) |

**Avantages** :
- ✅ Chargement rapide du site
- ✅ Qualité optimale selon le contexte
- ✅ Format WebP pour meilleure performance
- ✅ Images responsive (s'adaptent aux écrans)

---

## 🗑️ Supprimer ou Remplacer une Image

### Supprimer l'Image Principale
1. Ouvrir l'édition du produit
2. Dans la section "Image principale"
3. Cliquer sur l'icône **poubelle** 🗑️ sur l'aperçu
4. Sauvegarder les modifications

### Remplacer l'Image Principale
1. Ouvrir l'édition du produit
2. Supprimer l'image actuelle (icône poubelle)
3. Uploader une nouvelle image
4. Sauvegarder

### Supprimer une Image de la Galerie
1. Ouvrir l'édition du produit
2. Dans la section "Galerie photos"
3. Cliquer sur l'icône **poubelle** de l'image à supprimer
4. Sauvegarder les modifications

### Réorganiser la Galerie
1. Ouvrir l'édition du produit
2. Dans la section "Galerie photos"
3. **Glisser-déposer** les images pour changer l'ordre
4. Sauvegarder (l'ordre est préservé sur le site)

---

## 📝 Bonnes Pratiques

### Qualité des Images

✅ **À FAIRE** :
- Utiliser des photos nettes et bien éclairées
- Photographier sur un fond neutre
- Montrer la fraîcheur du produit
- Utiliser plusieurs angles pour la galerie
- Compresser les images avant upload (max 2 Mo)

❌ **À ÉVITER** :
- Photos floues ou mal cadrées
- Fonds encombrés ou distrayants
- Images trop lourdes (>2 Mo)
- Logos ou watermarks sur les produits
- Photos de mauvaise qualité

### Nommage des Fichiers

Avant d'uploader, renommer vos fichiers de manière descriptive :
```
✅ thiof-frais-1kg.jpg
✅ crevettes-roses-detail.jpg
✅ dorade-entiere-sur-glace.jpg

❌ IMG_1234.jpg
❌ photo.jpg
❌ image-sans-nom.jpg
```

### Organisation de la Galerie

Ordre recommandé pour les images de galerie :
1. **Vue d'ensemble** : Produit complet
2. **Vue de près** : Détails, texture
3. **Vue en situation** : Sur glace, emballé
4. **Vues alternatives** : Autres angles

---

## 🔍 Vérification de l'Affichage

### Après Upload, Vérifier :

1. **Dashboard** (Tableau des produits)
   - ✅ La miniature s'affiche correctement
   - ✅ Pas d'image cassée ou manquante

2. **Page Catalogue**
   - ✅ Aller sur : `http://votre-domaine.com/catalogue`
   - ✅ Vérifier que l'image du produit s'affiche
   - ✅ Vérifier le badge de catégorie

3. **Page Détail**
   - ✅ Cliquer sur le produit depuis le catalogue
   - ✅ Vérifier l'affichage de l'image principale
   - ✅ Tester la galerie (si plusieurs images)
   - ✅ Cliquer sur les miniatures
   - ✅ Tester les boutons précédent/suivant

---

## 🛠️ Résolution de Problèmes

### Problème : L'image ne s'affiche pas

**Solutions** :
1. Vérifier le format du fichier (JPG, PNG, WebP uniquement)
2. Vérifier la taille (max 2 Mo)
3. Attendre 10-15 secondes après l'upload
4. Rafraîchir la page du catalogue (F5)
5. Vider le cache du navigateur (Ctrl+Shift+R)

### Problème : L'image est floue

**Solutions** :
1. Uploader une image de meilleure résolution
2. Minimum recommandé : 1200x800px pour l'image principale
3. Éviter les images trop compressées

### Problème : L'upload échoue

**Solutions** :
1. Vérifier la taille du fichier (<2 Mo)
2. Vérifier le format (JPG, PNG, WebP)
3. Essayer de compresser l'image
4. Vérifier votre connexion internet
5. Réessayer plus tard

### Problème : Les images apparaissent dans le désordre

**Solutions** :
1. Éditer le produit
2. Dans "Galerie photos", glisser-déposer les images
3. Mettre l'image principale en premier
4. Sauvegarder les modifications

---

## 📱 Affichage Mobile

Les images sont automatiquement optimisées pour tous les appareils :

- **Desktop** : Haute résolution (large)
- **Tablette** : Résolution moyenne (medium)
- **Mobile** : Résolution adaptée avec lazy loading

**Test sur Mobile** :
1. Ouvrir le site sur votre smartphone
2. Vérifier le temps de chargement
3. Vérifier la qualité d'affichage
4. Tester la galerie tactile (swipe)

---

## ⚡ Astuces et Conseils

### Optimisation des Images Avant Upload

**Outils recommandés** (gratuits) :
- [TinyPNG](https://tinypng.com/) - Compression PNG/JPG
- [Squoosh](https://squoosh.app/) - Compression et conversion
- [GIMP](https://www.gimp.org/) - Édition avancée
- **Photoshop** : Exporter pour le web (qualité 80%)

### Photographier vos Produits

**Conseils photo** :
1. **Lumière naturelle** : Photographier près d'une fenêtre
2. **Fond blanc/neutre** : Mettre en valeur le produit
3. **Plusieurs angles** : Face, profil, dessus
4. **Contexte** : Sur glace, avec accompagnements
5. **Netteté** : Utiliser un trépied si possible

### Cohérence Visuelle

**Pour un site harmonieux** :
- Utiliser le même style de photos pour tous les produits
- Même fond, même éclairage
- Même cadrage et angle
- Photos professionnelles ou de même qualité

---

## 📊 Récapitulatif Rapide

| Action | Où | Comment |
|--------|-----|---------|
| **Uploader** | Dashboard → Produits → Créer/Éditer | Glisser-déposer ou cliquer |
| **Voir** | Site → Catalogue ou Page produit | Automatique après sauvegarde |
| **Supprimer** | Dashboard → Éditer produit → Icône poubelle | Cliquer et sauvegarder |
| **Réorganiser** | Dashboard → Galerie photos | Glisser-déposer |
| **Remplacer** | Dashboard → Supprimer puis uploader | 2 étapes |

---

## 📞 Support

Si vous rencontrez des difficultés :
1. Consulter ce guide
2. Vérifier `CORRECTIONS_IMAGES_FILAMENT.md` (documentation technique)
3. Vérifier les logs d'erreur dans le dashboard

---

**Date de création** : 2025-11-01  
**Version** : 1.0  
**Système** : Laravel 12 + Filament 4.0 + Spatie Media Library

✅ **Tout est configuré et prêt à l'emploi !**

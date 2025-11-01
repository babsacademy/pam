# Résoudre l’erreur `Vite manifest not found` sur un hébergement mutualisé (ex : Hostinger)

Votre site Laravel affiche une erreur comme :

> Vite manifest not found at: /public/build/manifest.json

C’est normal, car votre hébergeur ne compile pas les fichiers front (JS/CSS) pour vous.

---

## Solution simple : builder en local, uploader sur le serveur

### 1️⃣ Sur votre ordinateur (en local)

1. Ouvrez un terminal dans le dossier de votre projet Laravel.
2. Exécutez :
    ```bash
    npm install
    npm run build
    ```
    _(ou `yarn install && yarn build`, selon ce que vous utilisez)_
3. Vérifiez que le dossier `public/build` contient bien plusieurs fichiers (dont `manifest.json`).

### 2️⃣ Uploader sur votre serveur

1. Connectez-vous en FTP ou via le gestionnaire de fichiers Hostinger.
2. Allez dans le dossier :  
   `/public_html/public/` (sur Hostinger)
3. Supprimez (si besoin) le dossier `build` déjà présent.
4. Glissez-déposez ou upload le nouveau dossier `build` généré en local.

---

## Conseils

- Cette manipulation est **à refaire à chaque modification de JS/CSS**.
- Pas besoin de SSH. Tout se fait "en avance" sur votre poste.
- Ne jamais supprimer le dossier `public/build` sans l’avoir remplacé : sinon le site plantera!

---

## Astuce PRO

Si vous utilisez git :
- Retirez temporairement `public/build` du `.gitignore` pour l’ajouter une fois au dépôt
- Ou forcer son upload sur votre FTP à chaque build

---

## Résumé rapide

- Faites `npm run build` **en local**
- Uploadez tout le dossier `public/build` sur l’hébergement
- Rafraîchissez votre site : c’est résolu !

---

### Liens utiles

- [Docs Laravel Vite](https://laravel.com/docs/12.x/vite)
- [Erreur manifest not found – Explication StackOverflow (EN)](https://stackoverflow.com/questions/73009192/laravel-vite-manifest-not-found)

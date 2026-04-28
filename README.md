# Authentic Shoes — Boutique en ligne

Site e-commerce de sneakers et chaussures de luxe.

---

## Structure du projet

```
shoes-store/
├── index.php               ← Page principale (catalogue + filtres)
├── product.php             ← Détail d'un produit
├── contact.php             ← Formulaire de contact
├── includes/
│   ├── header.php          ← En-tête commun (HTML head + nav)
│   ├── footer.php          ← Pied de page commun
│   └── data.php            ← Catalogue PHP (chargé dynamiquement)
├── assets/
│   ├── css/style.css       ← Styles du site
│   ├── js/script.js        ← Interactivités (menu, panier, filtres)
│   └── img/                ← Images des chaussures
└── scripts/
    ├── detect_brands.py           ← Détection via Google Cloud Vision API
    └── detect_brands_local.py     ← Détection locale via CLIP (recommandé)
```

---

## Prérequis

- **PHP 7.4+** avec le module `gd` ou `exif` (optionnel)
- **Serveur web** (Apache via XAMPP recommandé)
- **Python 3.8+** (pour la détection de marques uniquement)

---

## Installation rapide

1. Placez le dossier dans `c:/xampp/htdocs/`
2. Démarrez **Apache** dans le panneau de contrôle XAMPP
3. Ouvrez :
   ```
   http://localhost/Projet%20PHP/Authentic_shoes/
   ```

---

## Détection des marques

Le site peut afficher automatiquement les vraies marques de vos images grâce à deux scripts Python.

### Option A — Détection locale (recommandée, gratuite)

Utilise le modèle **CLIP** d'OpenAI qui s'exécute sur votre ordinateur. Aucune clé API requise.

#### Étape 1 : Installer les dépendances

```bash
pip install torch torchvision transformers Pillow tqdm
```

> **Conseil** : si vous avez un GPU NVIDIA avec CUDA, installez `torch` avec le support CUDA pour accélérer le traitement.

#### Étape 2 : Lancer le script

```bash
cd "c:\xampp\htdocs\Projet PHP\Authentic_shoes"
python scripts/detect_brands_local.py
```

Le script va :
- télécharger le modèle CLIP (~600 Mo, une seule fois),
- analyser chaque image du dossier `assets/img/`,
- générer `includes/brands_mapping_local.json`.

#### Étape 3 : Rafraîchir le site

Retournez sur `index.php` — les marques détectées apparaissent automatiquement dans les filtres et les fiches produits.

---

### Option B — Détection via Google Cloud Vision API

Plus précis grâce à la détection de **logos**, mais nécessite un compte Google Cloud (facturation à l'usage).

#### Étape 1 : Créer un projet Google Cloud

1. Allez sur [Google Cloud Console](https://console.cloud.google.com/)
2. Créez un projet et activez l'**API Cloud Vision**
3. Générez un fichier de **clés JSON** (compte de service)

#### Étape 2 : Configurer l'environnement

```powershell
# Windows PowerShell
$env:GOOGLE_APPLICATION_CREDENTIALS = "C:\chemin\vers\votre-cle.json"
```

Ou dans l'invite de commandes CMD :
```cmd
set GOOGLE_APPLICATION_CREDENTIALS=C:\chemin\vers\votre-cle.json
```

#### Étape 3 : Installer et lancer

```bash
pip install google-cloud-vision
cd "c:\xampp\htdocs\Projet PHP\Authentic_shoes"
python scripts/detect_brands.py
```

Le script génère `includes/brands_mapping.json`.

---

## Fonctionnement de la base de données

`includes/data.php` charge les produits **uniquement** à partir des images réellement présentes dans `assets/img/`.

- Si un fichier `brands_mapping_local.json` ou `brands_mapping.json` existe → les marques affichées sont celles détectées automatiquement.
- Sinon → la marque affichée est `Unknown` jusqu'à ce que vous lanciez un script de détection.

Aucun produit n'est créé sans image correspondante.

---

## Fonctionnalités du site

- **Grille de produits responsive** avec pagination (24 produits/page)
- **Filtres par marque** générés dynamiquement
- **Page détail produit** avec image, description et prix
- **Formulaire de contact** fonctionnel
- **Menu responsive** (burger menu sur mobile)
- **Compteur de panier** en JavaScript
- **Lazy loading** des images pour de meilleures performances

---

## Personnalisation

### Ajouter / retirer des images

Déposez ou supprimez simplement des fichiers `.jpg` dans `assets/img/`.
Le catalogue se met à jour instantanément (pas de base de données SQL requise).

### Modifier les styles

Éditez `assets/css/style.css`. Le site utilise des **CSS variables** (`:root`) pour les couleurs, facilement modifiables.

---

## Aide & Support

- Problème avec CLIP ? Vérifiez que `torch` est bien installé : `python -c "import torch; print(torch.__version__)"`
- Problème avec Google Vision ? Vérifiez que `GOOGLE_APPLICATION_CREDENTIALS` pointe vers le bon fichier JSON.
- Le site affiche `Unknown` pour toutes les marques ? Lancez un des scripts de détection ci-dessus.


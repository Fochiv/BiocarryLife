# BiocarryLife — Site Web de commande

Site e-commerce complet pour **BiocarryLife**, entreprise camerounaise spécialisée dans les produits biologiques (cacao, café, cosmétiques, bien-être) et la restauration événementielle, basée à Douala.

## Slogan
> "Tout est bio chez nous"

## Stack technique
- **Frontend** : HTML5, CSS3, Bootstrap 5, JavaScript vanilla, jQuery
- **Backend** : PHP 8.2 (OOP, PDO)
- **Base de données** : MySQL 8.0
- **Librairies** : AOS (animations), Chart.js (admin), Bootstrap Icons
- **Démarrage** : `bash start.sh` (lance MySQL puis le serveur PHP sur le port 5000)

## Structure des dossiers
```
/
├── config/          — Configuration DB et constantes
├── includes/        — Classes PHP (Database, Auth, functions)
├── api/             — Endpoints JSON (produits, commandes, avis, contact)
│   └── admin/       — Endpoints admin
├── admin/           — Espace administration (login, dashboard, CRUD)
├── assets/
│   ├── css/         — style.css (palette verte/or, dark mode)
│   ├── js/          — i18n.js, cart.js, main.js
│   └── lang/        — fr.json, en.json (traductions)
├── images/          — Photos produits importées
├── uploads/products/— Images produits uploadées via admin
├── index.php        — Accueil
├── products.php     — Catalogue produits
├── about.php        — BiocarryLife (cacao, café)
├── restauration.php — Coffee Event, Location de salle
├── stores.php       — Nos boutiques (Google Maps)
├── contact.php      — Formulaire de contact
├── faq.php          — Questions fréquentes
├── legal.php        — Mentions légales
├── database.sql     — Schéma + données initiales
├── router.php       — Routeur PHP built-in server
└── start.sh         — Script de démarrage complet
```

## Démarrage
```bash
bash start.sh
```
Ce script :
1. Initialise MySQL si nécessaire
2. Lance MySQL en arrière-plan
3. Crée la base `biocarrylife` et l'utilisateur
4. Importe le schéma SQL
5. Lance le serveur PHP sur le port 5000

## Administration
- URL : `/admin/`
- Login : `Biocarrylife`
- Mot de passe : `Biocarrylife@2026`

## Fonctionnalités clés
- Catalogue produits avec filtres, recherche AJAX, tri
- Panier persistant (localStorage)
- Commande via WhatsApp (message pré-rempli)
- FR/EN bilingue (i18n JSON)
- Mode clair / sombre (localStorage)
- Admin complet : produits, catégories, commandes, avis, messages, paramètres
- Dashboard avec graphiques Chart.js
- Sécurité : PDO préparé, CSRF, hash bcrypt, limite tentatives connexion

## Informations BiocarryLife
- Téléphone : +237 690 316 041 / +237 674 493 242
- Horaires : 06h00 – 23h00, tous les jours
- Adresse : Bonanjo, Douala, Cameroun

## User preferences
- Langue principale : Français (FR), Anglais (EN) en secondaire
- Palette : Vert principal #2d7a2d, Vert foncé #1a4d1a, Or #f5a623
- Icônes : Bootstrap Icons (pas d'emojis dans l'UI)
- Animations : AOS (Animate On Scroll)
- Responsive : mobile-first

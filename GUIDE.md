# SymfoConnect - Guide de démarrage

## ✅ Modifications effectuées

### 1. Interface utilisateur améliorée
- **CSS moderne et responsive** avec dégradés, animations et meilleure UX
- **Navigation claire** avec emojis pour une meilleure lisibilité
- **Design épuré** avec une palette de couleurs cohérente (violet et gris)

### 2. Templates rénovés
- **Base template** : Navbar visible sur toutes les pages avec liens d'accueil, création de post, et profil
- **Accueil** : Affichage des derniers posts avec messages personnalisés
- **Profil** : Page dédiée avec la biographie et les posts de l'utilisateur
- **Création de post** : Formulaire amélioré pour publier des contenus

### 3. Fonctionnalités backend
- **Utilisateurs de test** : 4 utilisateurs prédéfinis pour tester (john_doe, marie_code, alex_tech, sophie_dev)
- **Posts de démonstration** : 8 posts créés par différents utilisateurs
- **Utilisateur par défaut** : john_doe utilisé par défaut pour créer des posts
- **Contrôleur SetupController** : Route dédiée pour générer les données de test

## 🚀 Comment utiliser

### Étape 1: Générer les données de test
Le serveur est déjà en cours d'exécution sur `http://localhost:8000`

**Option A: Via le navigateur**
1. Ouvrez `http://localhost:8000/setup/create-test-data`
2. Attendez que les données soient créées

**Option B: Via la ligne de commande**
```bash
cd c:\Users\PRINCE\symfonyconnect
php bin/console app:create-test-data
```

### Étape 2: Visualiser l'application
1. Allez sur `http://localhost:8000/` (Accueil)
2. Cliquez sur "✏️ Créer un post" pour ajouter un nouveau post
3. Cliquez sur "👤 Profil démo" pour voir les posts d'un utilisateur

## 📝 Identifiants des utilisateurs

| Username | Email | Mot de passe | Rôle |
|----------|-------|-------------|------|
| john_doe | john@example.com | password123 | Créateur de posts |
| marie_code | marie@example.com | password123 | Utilisateur de test |
| alex_tech | alex@example.com | password123 | Utilisateur de test |
| sophie_dev | sophie@example.com | password123 | Utilisateur de test |

## 📁 Fichiers modifiés/créés

- ✏️ **public/css/style.css** - CSS complètement révisé avec design moderne
- 📄 **templates/base.html.twig** - Navbar améliorée avec tous les liens
- 📄 **templates/home/index.html.twig** - Affichage des posts amélioré
- 📄 **templates/profile/index.html.twig** - Page profil rénovée
- 📄 **templates/post/new.html.twig** - Formulaire de création de post
- 🐍 **src/Controller/PostController.php** - Logique d'utilisateur par défaut
- 🐍 **src/Controller/SetupController.php** - Route de génération des données
- 🐍 **src/Command/CreateTestDataCommand.php** - Commande CLI pour les données

## ⚡ Points clés

✓ Les liens de navigation sont **toujours visibles** (plus besoin de s'identifier)
✓ Les utilisateurs **john_doe** est utilisé par défaut si aucun utilisateur n'est connecté
✓ L'interface est **responsive** et fonctionne sur mobile
✓ Les **animations** et **transitions** rendent l'UX plus fluide
✓ Le code est **bien structuré** et facile à maintenir

## 🎨 Couleurs du design

- **Primaire** : Violet (#667eea)
- **Secondaire** : Violet foncé (#764ba2)
- **Accent** : Bleu très foncé (#1a1a2e)
- **Arrière-plan** : Dégradé violet
- **Texte** : Gris (#333)

## 📞 Prochaines étapes

- Ajouter l'authentification réelle
- Intégrer un système de login/register
- Ajouter les commentaires sur les posts
- Implémenter les "likes"
- Ajouter le système de suivi d'utilisateurs

---

**Note**: L'application est prête à être testée! Allez sur `http://localhost:8000/setup/create-test-data` pour générer les données de test.

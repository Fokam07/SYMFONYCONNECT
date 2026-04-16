# 🌐 SymfoConnect - Application de Partage Communautaire

Une plateforme Symfony pour partager des posts avec la communauté.

## 🚀 Démarrage rapide

### Windows (PowerShell)
```powershell
# Exécutez le script de démarrage
./start.ps1
```

### Linux/Mac
```bash
# Exécutez le script de démarrage
bash start.sh
```

### Manuel

1. **Démarrer Docker**
```bash
docker-compose up -d
```

2. **Attendre que MySQL soit prêt** (~10 secondes)

3. **Créer la base de données**
```bash
php bin/console doctrine:database:create --if-not-exists
```

4. **Exécuter les migrations**
```bash
php bin/console doctrine:migrations:migrate --no-interaction
```

5. **Générer les données de test**
```bash
php bin/console app:create-test-data
```

6. **Démarrer le serveur Symfony**
```bash
php bin/console serve
```

## 📱 Accès à l'application

- **Application**: http://localhost:8000
- **PhpMyAdmin**: http://localhost:8081 (user: root, password: root)
- **Générateur de données**: http://localhost:8000/setup/create-test-data

## 🔑 Utilisateurs de test

| Utilisateur | Email | Mot de passe |
|-----------|-------|------------|
| john_doe | john@example.com | password123 |
| marie_code | marie@example.com | password123 |
| alex_tech | alex@example.com | password123 |
| sophie_dev | sophie@example.com | password123 |

## 📋 Fonctionnalités

✅ Affichage de la page d'accueil avec les derniers posts
✅ Création de nouveaux posts
✅ Affichage du profil utilisateur
✅ Design moderne et responsive
✅ Génération automatique de données de test

## 📁 Structure du projet

```
.
├── src/
│   ├── Controller/          # Contrôleurs
│   ├── Entity/              # Entités (User, Post)
│   ├── Form/                # Formulaires
│   ├── Repository/          # Repositories
│   └── Command/             # Commandes CLI
├── templates/               # Templates Twig
├── public/                  # Fichiers publics (CSS, JS)
├── config/                  # Configuration Symfony
└── migrations/              # Migrations Doctrine
```

## ⚙️ Configuration

La configuration se trouve dans:
- `config/` - Configuration générale
- `.env` - Variables d'environnement
- `compose.yaml` - Configuration Docker

## 🛠️ Commandes utiles

```bash
# Démarrer le serveur
php bin/console serve

# Créer une nouvelle migration
php bin/console make:migration

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Lister toutes les routes
php bin/console route:list

# Arrêter Docker
docker-compose down

# Voir les logs
docker-compose logs -f
```

## 🎨 Design

- **Couleur primaire**: Violet (#667eea)
- **Couleur secondaire**: Violet foncé (#764ba2)
- **Framework CSS**: CSS personnalisé (pas de Bootstrap/Tailwind)
- **Responsive**: Oui (fonctionne sur mobile)

## 📝 Notes importantes

- ❌ **Login/Register**: Non implémenté pour le moment
- ✅ **Utilisateur par défaut**: john_doe est utilisé par défaut
- ✅ **Posts**: Peuvent être créés par n'importe quel utilisateur
- ✅ **Profils**: Affichent les posts de l'utilisateur

## 🔮 Prochaines étapes

- [ ] Ajouter l'authentification réelle
- [ ] Implémenter login/register
- [ ] Ajouter les commentaires
- [ ] Ajouter les "likes"
- [ ] Système de suivi d'utilisateurs
- [ ] Recherche de posts
- [ ] Notifications

## 📞 Support

Pour des questions ou des problèmes, consultez le fichier `GUIDE.md`.

---

**Créé avec ❤️ avec Symfony**

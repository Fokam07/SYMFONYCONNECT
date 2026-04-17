# SymfoConnect - Guide d'implémentation des nouvelles fonctionnalités

## Résumé des modifications

J'ai implémenté les 4 fonctionnalités demandées pour finaliser SymfoConnect :

### 1. ✅ Messagerie privée
- **Entité** : `Message` avec relations sender/recipient
- **Repository** : `MessageRepository` avec méthodes pour conversations et lecture
- **Contrôleurs** : 
  - `MessageController::conversations()` - Liste les conversations
  - `MessageController::conversation($otherUser)` - Affiche une conversation et marque les messages comme lus
  - `MessageController::new($recipient)` - Envoyer un nouveau message
- **Templates** : 
  - `messages/conversations.html.twig` - Liste des conversations
  - `messages/conversation.html.twig` - Historique de conversation
  - `messages/new.html.twig` - Formulaire nouveau message
- **Routes** : 
  - `/messages` - Liste des conversations
  - `/messages/conversation/{id}` - Afficher/répondre à une conversation
  - `/messages/new/{id}` - Nouveau message à un utilisateur

### 2. ✅ API REST pour Posts
- **Configuration API Platform** sur l'entité Post avec :
  - ✅ Pagination : 10 items par page
  - ✅ Filtres de recherche :
    - Par contenu : `/api/posts?content=mot-clé`
    - Par auteur : `/api/posts?author.username=username`
  - ✅ Tri par date décroissante
- **Endpoints disponibles** :
  - `GET /api/posts` - Lister tous les posts (pagïnés)
  - `GET /api/posts/{id}` - Récupérer un post spécifique
  - `POST /api/posts` - Créer un post (authentifié)
- **Documentation** : Accessible via `/api` (Swagger UI)

### 3. ✅ Cache du fil d'actualité
- **TTL** : 5 minutes (300 secondes)
- **Implementation** : 
  - Cache applicatif dans `FeedController::index()`
  - Clé de cache unique par utilisateur : `feed_posts_USER_ID`
- **Invalidation** : 
  - Cache automatiquement invalidé dans `PostService::createPost()` quand :
    - L'auteur du post crée un nouveau post
    - Le cache est supprimé pour tous ses followers

### 4. ✅ Notifications par email asynchrones
- **Message** : `SendPrivateMessageNotification` - Envoyé au MessageBus
- **Handler** : `SendPrivateMessageNotificationHandler` - Traite l'envoi d'email
- **Configuration** : Routée vers `async` transport dans `messenger.yaml`
- **Template email** : `emails/private_message.html.twig`
- **Fonctionnement** : 
  - Quand un message privé est envoyé, il est mis en queue pour traitement asynchrone
  - Un worker peut traiter les messages avec : `php bin/console messenger:consume async`

---

## 🚀 Étapes de déploiement

### 1. Générer la migration pour la table `message`
```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

### 2. Configurer le transporteur Messenger (optionnel)
Par défaut, Messenger utilise la base de données. Pour utiliser un transport asynchrone (RabbitMQ, Redis, etc.), configurez dans `.env` :
```
MESSENGER_TRANSPORT_DSN=doctrine://default?auto_setup=1
```

### 3. Ajouter le lien vers la messagerie dans le template profil
Ouvrez `templates/profile/show.html.twig` et ajoutez un bouton pour envoyer un message (si ce n'est pas l'utilisateur connecté) :
```twig
{% if app.user and app.user.username != profile_user.username %}
    <a href="{{ path('app_messages_new', {'id': profile_user.id}) }}" class="btn btn-primary">
        💬 Envoyer un message
    </a>
{% endif %}
```

---

## 🧪 Tests et vérification

### Tester la messagerie
1. Connectez-vous avec un utilisateur (ex: user1)
2. Allez sur le profil d'un autre utilisateur (ex: user2)
3. Cliquez sur "Envoyer un message"
4. Envoyez un message
5. Allez à `/messages` pour voir les conversations
6. Cliquez sur la conversation pour voir l'historique

### Tester l'API REST
```bash
# Lister tous les posts
curl http://localhost:8000/api/posts

# Rechercher par contenu
curl "http://localhost:8000/api/posts?content=symfony"

# Rechercher par auteur
curl "http://localhost:8000/api/posts?author.username=john"

# Créer un post (avec authentification JWT ou sessionId)
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -d '{"content": "Mon post"}'
```

**Documentation Swagger** : Accédez à `http://localhost:8000/api` pour voir la documentation interactive.

### Tester le cache (5 minutes TTL)
1. Accédez à `/feed` - Le cache est créé
2. Créez un nouveau post en tant qu'utilisateur suivi
3. Le cache des followers est invalidé immédiatement
4. Attendez 5 minutes ou créez un autre post - Nouveau cache généré

### Tester les notifications par email asynchrones
1. **Vérifier la file d'attente** :
   ```bash
   php bin/console messenger:stats
   ```

2. **Traiter les messages en queue** :
   ```bash
   php bin/console messenger:consume async -vv
   ```
   Le `-vv` affiche les logs de traitement.

3. **Vérifier les emails envoyés** :
   - En mode développement, les emails sont visibles dans le profiler Symfony
   - En production, vérifiez la configuration du mailer dans `.env`

---

## 📋 Fichiers créés/modifiés

### Créés
- `src/Entity/Message.php` - Entité Message
- `src/Repository/MessageRepository.php` - Repository avec requêtes optimisées
- `src/Controller/MessageController.php` - Contrôleur de messagerie
- `src/Message/SendPrivateMessageNotification.php` - Message pour Messenger
- `src/MessageHandler/SendPrivateMessageNotificationHandler.php` - Handler email
- `templates/messages/conversations.html.twig` - Liste des conversations
- `templates/messages/conversation.html.twig` - Affichage conversation
- `templates/messages/new.html.twig` - Nouveau message
- `templates/emails/private_message.html.twig` - Template email

### Modifiés
- `src/Entity/User.php` - Ajout Groups sur relations (évite références circulaires)
- `src/Entity/Post.php` - Configuration API Platform avec filtres/pagination
- `src/Controller/FeedController.php` - Ajout cache 5 min
- `src/Service/PostService.php` - Invalidation cache sur création post
- `config/packages/messenger.yaml` - Routage SendPrivateMessageNotification vers async

---

## ⚠️ Problèmes résolus

### Référence circulaire API
- ✅ Ajout de Groups distincts sur les relations User (posts, following, followers, notifications)
- ✅ Empêche la sérialisation infinie User → Post → User → ...

### Pagination API
- ✅ Configurée automatiquement par API Platform (10 items par page)

### Performance du cache
- ✅ Cache par utilisateur (isolation des données)
- ✅ Invalidation smart au lieu de tout effacer

---

## 🔧 Configuration supplémentaire recommandée

### Mailer (pour emails en production)
Dans `.env` :
```
MAILER_DSN=smtp://user:pass@smtp.example.com:587?encryption=tls
```

### Authentification API
Pour protéger les endpoints POST/PUT/DELETE, configurez l'authentification :
- JWT (JSON Web Tokens)
- OAuth2
- Session-based (par défaut)

### Cache
Pour utiliser Redis au lieu de la base de données :
```
CACHE_DSN=redis://localhost:6379
```

---

## ✅ Checklist finale

- [ ] Migration générée et exécutée (`make:migration` + `migrate`)
- [ ] MessageController accessible via `/messages`
- [ ] Bouton "Envoyer un message" dans profil utilisateur
- [ ] API accessible via `/api/posts` avec Swagger UI
- [ ] Feed cache fonctionne (affichage rapide)
- [ ] Messenger worker peut traiter les notifications (`messenger:consume async`)
- [ ] Tests de messagerie privée effectués
- [ ] Tests de l'API REST effectués

---

Vous pouvez maintenant finaliser SymfoConnect ! 🎉

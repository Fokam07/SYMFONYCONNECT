#!/bin/bash
# Script de démarrage pour SymfoConnect

echo "🚀 Démarrage de SymfoConnect..."
echo ""

# Étape 1: Démarrer Docker Compose
echo "1️⃣ Démarrage de Docker Compose (MySQL, PhpMyAdmin)..."
docker-compose up -d

echo "⏳ Attente que MySQL soit prêt..."
sleep 10

# Étape 2: Vérifier la connexion à la base de données
echo ""
echo "2️⃣ Vérification de la connexion à la base de données..."
php bin/console doctrine:database:create --if-not-exists

# Étape 3: Exécuter les migrations
echo ""
echo "3️⃣ Exécution des migrations..."
php bin/console doctrine:migrations:migrate --no-interaction

# Étape 4: Créer les données de test
echo ""
echo "4️⃣ Création des données de test..."
php bin/console app:create-test-data

echo ""
echo "✅ Configuration terminée!"
echo ""
echo "📱 Accédez à l'application:"
echo "   - Application: http://localhost:8000"
echo "   - PhpMyAdmin: http://localhost:8081"
echo "   - Générateur de données: http://localhost:8000/setup/create-test-data"
echo ""
echo "🔑 Utilisateurs de test:"
echo "   - john_doe (john@example.com)"
echo "   - marie_code (marie@example.com)"
echo "   - alex_tech (alex@example.com)"
echo "   - sophie_dev (sophie@example.com)"
echo ""
echo "📝 Pour stopper l'application:"
echo "   docker-compose down"

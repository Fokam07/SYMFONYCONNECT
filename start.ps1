# Script de démarrage pour SymfoConnect (Windows PowerShell)

Write-Host "🚀 Demarrage de SymfoConnect..." -ForegroundColor Cyan
Write-Host ""

# Étape 1: Démarrer Docker Compose
Write-Host "1️⃣ Demarrage de Docker Compose (MySQL, PhpMyAdmin)..." -ForegroundColor Yellow
docker-compose up -d

Write-Host "⏳ Attente que MySQL soit pret..." -ForegroundColor Gray
Start-Sleep -Seconds 10

# Étape 2: Vérifier la connexion à la base de données
Write-Host ""
Write-Host "2️⃣ Verification de la connexion a la base de donnees..." -ForegroundColor Yellow
php bin/console doctrine:database:create --if-not-exists

# Étape 3: Exécuter les migrations
Write-Host ""
Write-Host "3️⃣ Execution des migrations..." -ForegroundColor Yellow
php bin/console doctrine:migrations:migrate --no-interaction

# Étape 4: Créer les données de test
Write-Host ""
Write-Host "4️⃣ Creation des donnees de test..." -ForegroundColor Yellow
php bin/console app:create-test-data

Write-Host ""
Write-Host "✅ Configuration terminee!" -ForegroundColor Green
Write-Host ""
Write-Host "📱 Acces a l'application:" -ForegroundColor Cyan
Write-Host "   - Application: http://localhost:8000" -ForegroundColor White
Write-Host "   - PhpMyAdmin: http://localhost:8081" -ForegroundColor White
Write-Host "   - Generateur de donnees: http://localhost:8000/setup/create-test-data" -ForegroundColor White
Write-Host ""
Write-Host "🔑 Utilisateurs de test:" -ForegroundColor Cyan
Write-Host "   - john_doe (john@example.com)" -ForegroundColor White
Write-Host "   - marie_code (marie@example.com)" -ForegroundColor White
Write-Host "   - alex_tech (alex@example.com)" -ForegroundColor White
Write-Host "   - sophie_dev (sophie@example.com)" -ForegroundColor White
Write-Host ""
Write-Host "📝 Pour stopper l'application:" -ForegroundColor Cyan
Write-Host "   docker-compose down" -ForegroundColor White

#!/bin/bash

################################################################################
# SymfoConnect - Deployment Script
#
# This script automates the deployment process for SymfoConnect on production.
# Usage: ./deploy.sh [environment]
#
# Prerequisites:
# - SSH access to the production server
# - PHP 8.2+ installed on the server
# - Composer installed globally
# - Git installed on the server
# - MySQL/MariaDB database prepared
# - Redis (optional, for better caching)
################################################################################

set -e  # Exit on any error

# Color output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
ENVIRONMENT=${1:-prod}
DEPLOY_DIR="/var/www/symfoconnect"
SHARED_DIR="$DEPLOY_DIR/shared"
RELEASES_DIR="$DEPLOY_DIR/releases"
CURRENT_DIR="$DEPLOY_DIR/current"
APP_ENV="prod"

echo -e "${YELLOW}=== SymfoConnect Deployment Script ===${NC}"
echo "Environment: $ENVIRONMENT"
echo "Deploy directory: $DEPLOY_DIR"
echo ""

################################################################################
# 1. Clone or update the repository
################################################################################
echo -e "${YELLOW}[1/7] Cloning/Updating repository...${NC}"

if [ ! -d "$DEPLOY_DIR/.git" ]; then
    echo "Cloning repository..."
    git clone https://github.com/YOUR_GITHUB/symfoconnect.git "$DEPLOY_DIR"
else
    echo "Updating repository..."
    cd "$DEPLOY_DIR"
    git fetch origin
    git reset --hard origin/main
fi

################################################################################
# 2. Create shared directories for uploads, logs, etc.
################################################################################
echo -e "${YELLOW}[2/7] Setting up shared directories...${NC}"

mkdir -p "$SHARED_DIR/var/log"
mkdir -p "$SHARED_DIR/var/cache"
mkdir -p "$SHARED_DIR/public/uploads"

# Ensure proper permissions
chmod -R 755 "$SHARED_DIR"
chown -R www-data:www-data "$SHARED_DIR"

################################################################################
# 3. Install PHP dependencies
################################################################################
echo -e "${YELLOW}[3/7] Installing PHP dependencies...${NC}"

cd "$DEPLOY_DIR"

# Copy .env.prod.local if it doesn't exist
if [ ! -f ".env.prod.local" ]; then
    echo -e "${RED}ERROR: .env.prod.local not found!${NC}"
    echo "Please create .env.prod.local based on .env.prod.local.example"
    echo "Then run the deployment script again."
    exit 1
fi

# Install dependencies
composer install --no-interaction --prefer-dist --optimize-autoloader

################################################################################
# 4. Run database migrations
################################################################################
echo -e "${YELLOW}[4/7] Running database migrations...${NC}"

php bin/console doctrine:migrations:migrate --env=$APP_ENV --no-interaction

################################################################################
# 5. Clear and warm up the cache
################################################################################
echo -e "${YELLOW}[5/7] Clearing and warming up cache...${NC}"

# Clear cache
php bin/console cache:clear --env=$APP_ENV

# Warm up cache for better performance
php bin/console cache:warmup --env=$APP_ENV

################################################################################
# 6. Compile assets and run webpack
################################################################################
echo -e "${YELLOW}[6/7] Compiling assets...${NC}"

# If using Webpack/Encore
if [ -f "webpack.config.js" ]; then
    npm install
    npm run build
fi

# If using Asset Mapper
php bin/console asset-map:compile --env=$APP_ENV

################################################################################
# 7. Set permissions and finalize
################################################################################
echo -e "${YELLOW}[7/7] Setting permissions and finalizing...${NC}"

# Set permissions for var directory
chmod -R 777 var/cache var/log

# Symlink shared directories
ln -sf "$SHARED_DIR/var/log" "var/log"
ln -sf "$SHARED_DIR/public/uploads" "public/uploads"

# Set proper permissions for web root
chown -R www-data:www-data .
chmod -R 755 public

################################################################################
# Optional: Run tests
################################################################################
read -p "Do you want to run tests? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    echo -e "${YELLOW}Running tests...${NC}"
    php bin/phpunit
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ All tests passed!${NC}"
    else
        echo -e "${RED}✗ Some tests failed!${NC}"
        exit 1
    fi
fi

################################################################################
# Optional: Clear OPcache
################################################################################
if command -v php &> /dev/null; then
    echo -e "${YELLOW}Clearing OPcache...${NC}"
    php -r 'opcache_reset();' || true
fi

################################################################################
# Deployment Summary
################################################################################
echo ""
echo -e "${GREEN}=== Deployment Completed Successfully ===${NC}"
echo ""
echo "Summary:"
echo "  Environment:    $APP_ENV"
echo "  Deploy dir:     $DEPLOY_DIR"
echo "  PHP version:    $(php -v | head -n1)"
echo "  Composer:       $(composer --version)"
echo ""
echo "Next steps:"
echo "  1. Verify the application: https://your-domain.com"
echo "  2. Check logs: tail -f $SHARED_DIR/var/log/prod.log"
echo "  3. Monitor database: mysql -u user -p symfoconnect_prod"
echo ""
echo "Useful commands:"
echo "  - Cache clear:     php bin/console cache:clear --env=prod"
echo "  - Migrations:      php bin/console doctrine:migrations:status --env=prod"
echo "  - User fixtures:   php bin/console doctrine:fixtures:load --env=prod"
echo ""
echo -e "${GREEN}✓ Deployment complete!${NC}"

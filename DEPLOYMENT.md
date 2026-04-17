# 🚀 SymfoConnect - Deployment Guide

## Prerequisites

Before deploying SymfoConnect to production, ensure you have:

- PHP 8.2+ with extensions: PDO, OpenSSL, ctype, iconv, JSON, SPL, Tokenizer, xml, MBstring, filter, hash
- MySQL 8.0+ or MariaDB 10.4+
- Redis 6.0+ (optional but recommended for caching and async jobs)
- Composer 2.x
- Git
- SSH access to production server
- SSL certificate (Let's Encrypt recommended)
- Domain name

---

## Step-by-Step Deployment

### 1. Prepare Production Server

```bash
# SSH to your production server
ssh user@your-production-server.com

# Create application directory
sudo mkdir -p /var/www/symfoconnect
sudo chown $USER:$USER /var/www/symfoconnect
```

### 2. Clone Repository

```bash
cd /var/www/symfoconnect
git clone https://github.com/YOUR_GITHUB/symfoconnect.git .
```

### 3. Configure Environment

```bash
# Copy example env file
cp .env.prod.local.example .env.prod.local

# Edit with your production values
nano .env.prod.local
```

**Required variables to configure:**

```env
APP_SECRET=<generate-32-char-random-string>
DATABASE_URL=mysql://user:password@localhost:3306/symfoconnect_prod?serverVersion=8.0&charset=utf8mb4
MAILER_DSN=smtp://your-email:password@smtp.gmail.com:587?encryption=tls
DEFAULT_URI=https://your-production-domain.com
```

### 4. Run Automated Deployment Script

```bash
chmod +x deploy.sh
./deploy.sh prod
```

This script will automatically:
- ✅ Install PHP dependencies
- ✅ Run database migrations
- ✅ Clear and warm cache
- ✅ Compile assets
- ✅ Set proper permissions
- ✅ Run tests (optional)

---

## Manual Deployment Steps

If you prefer to deploy manually:

### Install Dependencies
```bash
composer install --no-interaction --prefer-dist --optimize-autoloader
```

### Setup Database
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
```

### Clear Cache
```bash
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod
```

### Compile Assets
```bash
npm install
npm run build
```

### Run Tests
```bash
php bin/phpunit
```

### Set Permissions
```bash
chmod -R 755 public
chmod -R 777 var/cache var/log
chown -R www-data:www-data .
```

---

## Configure Web Server

### Nginx Configuration

Create `/etc/nginx/sites-available/symfoconnect`:

```nginx
server {
    listen 443 ssl http2;
    server_name your-production-domain.com;

    ssl_certificate /etc/letsencrypt/live/your-domain/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain/privkey.pem;

    root /var/www/symfoconnect/public;
    index index.php;

    # Logging
    access_log /var/log/nginx/symfoconnect_access.log;
    error_log /var/log/nginx/symfoconnect_error.log;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' https:; script-src 'self' 'unsafe-inline' https:; style-src 'self' 'unsafe-inline' https:" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
    }

    location ~ /\. {
        deny all;
    }

    location ~ /var/ {
        deny all;
    }
}

# Redirect HTTP to HTTPS
server {
    listen 80;
    server_name your-production-domain.com;
    return 301 https://$server_name$request_uri;
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/symfoconnect /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Apache Configuration

Create `/etc/apache2/sites-available/symfoconnect.conf`:

```apache
<VirtualHost *:443>
    ServerName your-production-domain.com
    DocumentRoot /var/www/symfoconnect/public

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/your-domain/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/your-domain/privkey.pem

    <Directory /var/www/symfoconnect/public>
        AllowOverride All
        Order Allow,Deny
        Allow from All
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^(.*)$ index.php [QSA,L]
        </IfModule>
    </Directory>

    LogLevel warn
    ErrorLog /var/log/apache2/symfoconnect_error.log
    CustomLog /var/log/apache2/symfoconnect_access.log combined
</VirtualHost>

# Redirect HTTP to HTTPS
<VirtualHost *:80>
    ServerName your-production-domain.com
    Redirect permanent / https://your-production-domain.com/
</VirtualHost>
```

Enable the site:
```bash
sudo a2enmod rewrite
sudo a2ensite symfoconnect
sudo a2dissite 000-default
sudo apache2ctl configtest
sudo systemctl reload apache2
```

---

## Setup SSL with Let's Encrypt

```bash
sudo apt install certbot python3-certbot-nginx

# For Nginx
sudo certbot certonly --nginx -d your-production-domain.com

# For Apache
sudo certbot certonly --apache -d your-production-domain.com

# Auto-renewal
sudo certbot renew --dry-run
```

---

## Setup Messenger/Queue (Optional)

For asynchronous email sending:

```bash
# Start Messenger consumer
php bin/console messenger:consume async -vv

# Setup as systemd service
sudo nano /etc/systemd/system/symfoconnect-messenger.service
```

Service file content:
```ini
[Unit]
Description=SymfoConnect Messenger Consumer
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/symfoconnect
ExecStart=/usr/bin/php /var/www/symfoconnect/bin/console messenger:consume async -vv
Restart=on-failure
RestartSec=10

[Install]
WantedBy=multi-user.target
```

Enable service:
```bash
sudo systemctl daemon-reload
sudo systemctl enable symfoconnect-messenger
sudo systemctl start symfoconnect-messenger
```

---

## Monitor and Maintain

### Check Application Logs
```bash
tail -f /var/www/symfoconnect/var/log/prod.log
```

### Check Database Status
```bash
mysql -u symfoconnect_user -p symfoconnect_prod
SHOW STATUS;
```

### Clear Cache Remotely
```bash
php bin/console cache:clear --env=prod
```

### Run Database Migrations
```bash
php bin/console doctrine:migrations:migrate --no-interaction
```

### Backup Database
```bash
mysqldump -u symfoconnect_user -p symfoconnect_prod > backup_$(date +%Y%m%d).sql
```

---

## Troubleshooting

### 500 Error - Check Logs
```bash
tail -50 /var/www/symfoconnect/var/log/prod.log
```

### Database Connection Failed
```bash
# Verify .env.prod.local has correct DATABASE_URL
# Test connection
php bin/console doctrine:query:sql "SELECT 1"
```

### Permission Denied
```bash
sudo chown -R www-data:www-data /var/www/symfoconnect
chmod -R 755 /var/www/symfoconnect/public
chmod -R 777 /var/www/symfoconnect/var/cache
chmod -R 777 /var/www/symfoconnect/var/log
```

### High Memory Usage
```bash
# Increase PHP memory limit in php.ini
memory_limit = 512M

# Restart PHP-FPM
sudo systemctl restart php8.2-fpm
```

---

## Performance Optimization

### Enable Redis Caching
```bash
# Update .env.prod.local
CACHE_DSN=redis://localhost:6379
```

### Setup OPcache
```bash
# In php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
```

### Database Query Optimization
```bash
# Analyze slow queries
SET SESSION sql_mode='';
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2;
```

---

## Backup Strategy

### Automated Daily Backup
```bash
#!/bin/bash
# /usr/local/bin/backup-symfoconnect.sh

BACKUP_DIR="/backups/symfoconnect"
DATE=$(date +%Y%m%d_%H%M%S)

mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u symfoconnect_user -p$DB_PASSWORD symfoconnect_prod | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/symfoconnect/public/uploads

# Keep only last 30 days
find $BACKUP_DIR -name "db_*.sql.gz" -mtime +30 -delete
find $BACKUP_DIR -name "files_*.tar.gz" -mtime +30 -delete
```

Add to crontab:
```bash
0 2 * * * /usr/local/bin/backup-symfoconnect.sh
```

---

## Security Checklist

- ✅ SSL/TLS certificate installed
- ✅ Firewall rules configured (only 80, 443 open)
- ✅ SSH key-based authentication enabled
- ✅ Root login disabled
- ✅ `.env` files not committed to git
- ✅ Database backups automated
- ✅ Log monitoring enabled
- ✅ Rate limiting configured
- ✅ CSRF protection enabled
- ✅ Content Security Policy headers set

---

## Support

For issues or questions:
- 📧 Email: support@symfoconnect.com
- 📝 Documentation: https://docs.symfoconnect.com
- 🐛 Issue Tracker: https://github.com/YOUR_GITHUB/symfoconnect/issues

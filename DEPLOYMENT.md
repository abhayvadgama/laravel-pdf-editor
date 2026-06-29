# PDF Editor Online — Ubuntu Deployment Guide

## Server Requirements

- Ubuntu 22.04 LTS
- 2 vCPUs, 2GB RAM minimum (4GB recommended)
- 20GB SSD storage
- PHP 8.3+, MySQL 8, Redis 7, Nginx

---

## Step 1: Initial Server Setup

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mysql-server redis-server php8.3-fpm php8.3-cli \
  php8.3-mysql php8.3-mbstring php8.3-xml php8.3-gd php8.3-curl \
  php8.3-redis php8.3-bcmath php8.3-opcache unzip git curl

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

## Step 2: MySQL Setup

```bash
sudo mysql_secure_installation
sudo mysql -u root -p

CREATE DATABASE pdf_editor_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'pdf_editor_user'@'localhost' IDENTIFIED BY 'your_strong_password';
GRANT ALL PRIVILEGES ON pdf_editor_online.* TO 'pdf_editor_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## Step 3: Deploy Application

```bash
cd /var/www
sudo git clone https://github.com/yourusername/pdf-editor-online.git
cd pdf-editor-online

sudo composer install --no-dev --optimize-autoloader
sudo cp .env.example .env
sudo nano .env   # Fill in your credentials

sudo php artisan key:generate
sudo php artisan migrate --force
sudo php artisan db:seed --force
sudo php artisan pdf:seed-seo

sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

sudo php artisan config:cache
sudo php artisan route:cache
sudo php artisan view:cache
```

## Step 4: Nginx Configuration

```bash
sudo cp /var/www/pdf-editor-online/docker/nginx.conf /etc/nginx/sites-available/pdf-editor-online
sudo ln -s /etc/nginx/sites-available/pdf-editor-online /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

## Step 5: SSL Certificate (Let's Encrypt)

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d pdfeditoronline.com -d www.pdfeditoronline.com
```

## Step 6: Queue Workers (Supervisor)

```bash
sudo apt install -y supervisor
sudo cp /var/www/pdf-editor-online/docker/supervisord.conf /etc/supervisor/conf.d/pdf-editor.conf
sudo supervisorctl reread && sudo supervisorctl update
sudo supervisorctl start all
```

## Step 7: Scheduler (Cron)

```bash
sudo crontab -e -u www-data
# Add:
* * * * * cd /var/www/pdf-editor-online && php artisan schedule:run >> /dev/null 2>&1
```

## Performance Optimization

```bash
# OPcache
sudo php artisan config:cache
sudo php artisan route:cache
sudo php artisan view:cache
sudo php artisan event:cache

# Redis cache for sessions
# Set SESSION_DRIVER=redis in .env

# Log rotation
sudo nano /etc/logrotate.d/pdf-editor
```

## Monitoring

```bash
# Check queue workers
sudo supervisorctl status

# Check logs
tail -f /var/www/pdf-editor-online/storage/logs/laravel.log

# Check Redis
redis-cli ping

# Check failed jobs
php artisan queue:failed
```

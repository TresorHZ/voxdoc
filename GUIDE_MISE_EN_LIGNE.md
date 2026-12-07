# Mettre VoxDoc en ligne (serveur VPS Ubuntu 24.04)

Prévoyez un VPS d'au moins **2 Go de RAM** (environ 5 à 8 € / mois chez Hetzner, Contabo ou OVH) et un nom de domaine
(ex. voxdoc.africa ou .com). Les commandes ci-dessous se tapent sur le serveur, en SSH, en tant que `root`.

## 1. Préparer le serveur
```bash
apt update && apt upgrade -y
apt install -y nginx mysql-server ffmpeg git unzip supervisor certbot python3-certbot-nginx software-properties-common
add-apt-repository -y ppa:ondrej/php && apt update
apt install -y php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-bcmath php8.4-intl
curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
```
Limites d'envoi (fichiers de 25 Mo) :
```bash
sed -i 's/^upload_max_filesize.*/upload_max_filesize = 30M/;s/^post_max_size.*/post_max_size = 32M/' /etc/php/8.4/fpm/php.ini
systemctl restart php8.4-fpm
```

## 2. Base de données
```bash
mysql -e "CREATE DATABASE voxdoc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -e "CREATE USER 'voxdoc'@'localhost' IDENTIFIED BY 'CHOISISSEZ_UN_MOT_DE_PASSE_LONG';"
mysql -e "GRANT ALL ON voxdoc.* TO 'voxdoc'@'localhost';"
```

## 3. Envoyer le projet
Le plus simple : mettez votre projet sur un dépôt GitHub **privé** (jamais le fichier `.env`), puis :
```bash
cd /var/www && git clone https://github.com/VOTRE_COMPTE/voxdoc.git && cd voxdoc
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
```

## 4. Fichier .env de production
Éditez `/var/www/voxdoc/.env` (`nano .env`) :
```
APP_NAME="VoxDoc Africa"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
APP_LOCALE=fr

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=voxdoc
DB_USERNAME=voxdoc
DB_PASSWORD=le_mot_de_passe_choisi
QUEUE_CONNECTION=database
SESSION_DRIVER=database

VOXDOC_STT=groq
GROQ_API_KEY=...        # une NOUVELLE clé, jamais celle collée dans le chat
LLM_API_KEY=...
LLM_MODEL=openai/gpt-oss-120b

PAY_HOLDER=Nom du titulaire
PAY_MTN=01XXXXXXXX
PAY_MOOV=01XXXXXXXX
PAY_WHATSAPP=229XXXXXXXX
LEGAL_EDITOR="Votre nom ou raison sociale"
LEGAL_EMAIL=contact@votre-domaine.com
LEGAL_CITY="Cotonou, Bénin"
```
(Gardez les noms exacts de variables que vous utilisez déjà dans votre `.env` local pour les clés.)

Puis :
```bash
php artisan migrate --force
php artisan storage:link
chown -R www-data:www-data /var/www/voxdoc && chmod -R 775 storage bootstrap/cache
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## 5. Nginx
`nano /etc/nginx/sites-available/voxdoc` :
```nginx
server {
    server_name votre-domaine.com www.votre-domaine.com;
    root /var/www/voxdoc/public;
    index index.php;
    client_max_body_size 32M;

    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
    }
    location ~ /\.(?!well-known).* { deny all; }
}
```
```bash
ln -s /etc/nginx/sites-available/voxdoc /etc/nginx/sites-enabled/
nginx -t && systemctl reload nginx
```
Dans le panneau de votre domaine, créez un enregistrement **A** qui pointe vers l'adresse IP du serveur. Une fois qu'il est actif :
```bash
certbot --nginx -d votre-domaine.com -d www.votre-domaine.com
```
(le cadenas HTTPS est gratuit et se renouvelle seul).

## 6. Le traitement en arrière-plan (indispensable)
`nano /etc/supervisor/conf.d/voxdoc-worker.conf` :
```
[program:voxdoc-worker]
command=php /var/www/voxdoc/artisan queue:work --sleep=3 --tries=1 --timeout=1300
user=www-data
autostart=true
autorestart=true
stopasgroup=true
stdout_logfile=/var/www/voxdoc/storage/logs/worker.log
```
```bash
supervisorctl reread && supervisorctl update && supervisorctl status
```
Après chaque mise à jour du code ou du `.env` : `php artisan config:cache && supervisorctl restart voxdoc-worker:*`.

## 7. Suppression automatique des textes après 7 jours
Dans `routes/console.php`, ajoutez : `Schedule::command('voxdoc:purge')->daily();` puis `crontab -e` :
```
* * * * * cd /var/www/voxdoc && php artisan schedule:run >> /dev/null 2>&1
```

## 8. Premier administrateur
Créez votre compte sur le site, puis :
```bash
php artisan voxdoc:admin votre@email.com
```
La page `/admin` est alors accessible : paiements à confirmer, utilisateurs, échecs.

## 9. Sécurité de base
```bash
ufw allow OpenSSH && ufw allow 'Nginx Full' && ufw enable
apt install -y unattended-upgrades
```
- Sauvegardez la base chaque jour : `mysqldump voxdoc | gzip > /root/voxdoc-$(date +%F).sql.gz` (à mettre dans le cron).
- Ne mettez jamais le `.env` ni vos clés sur GitHub.

## 10. Mettre à jour le site plus tard
```bash
cd /var/www/voxdoc && git pull && composer install --no-dev --optimize-autoloader
php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache
supervisorctl restart voxdoc-worker:*
```

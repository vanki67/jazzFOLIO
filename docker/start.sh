#!/bin/sh
set -eu
cd /var/www/html
mkdir -p /data storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
# La clave y la base de datos quedan en el volumen persistente.
if [ ! -s /data/app.key ]; then
    umask 077
    php -r 'echo "base64:".base64_encode(random_bytes(32));' > /data/app.key
fi
umask 022
sed "s|^APP_KEY=.*|APP_KEY=$(cat /data/app.key)|" .env.example > .env
chown root:www-data .env
chmod 640 .env
touch /data/database.sqlite
chown www-data:www-data /data /data/database.sqlite
chown -R www-data:www-data storage bootstrap/cache
su -s /bin/sh www-data -c 'php artisan migrate --force'
if [ ! -f /data/.seeded ]; then
    su -s /bin/sh www-data -c 'php artisan db:seed --force'
    touch /data/.seeded /data/.seeded-matias-v2
elif [ ! -f /data/.seeded-matias-v2 ]; then
    # Completar una sola vez el perfil de Matías con sus cursos aprobados.
    su -s /bin/sh www-data -c 'php artisan db:seed --class=MatiasSeeder --force'
    touch /data/.seeded-matias-v2
fi
exec "$@"

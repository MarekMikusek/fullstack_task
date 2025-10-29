#!/bin/bash

set -e # Exit immediately if a command exits with a non-zero status.

cd /var/www

# Create necessary directories
mkdir -p storage/app storage/app/public storage/app/upload storage/logs storage/framework storage/framework/sessions storage/framework/cache storage/framework/testing storage/framework/views storage/import

# Wait for MariaDB to be ready
>&2 echo "Waiting for mariadb to be ready..."
/wait-for-it.sh mariadb:3306 -t 60 --strict
if [ $? -ne 0 ]; then
    >&2 echo "Error: mariadb is not available"
    exit 1
fi
>&2 echo "mariadb is ready!"

# Start services
service php8.3-fpm start
service ssh start

# Start supervisord (which manages PHP-FPM workers, Horizon, Scheduler, etc.)
/usr/bin/supervisord -n -c /etc/supervisord.conf

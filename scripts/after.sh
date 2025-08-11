#!/bin/bash

# Navigate to the API directory
cd /var/www/lenox-property-cicd

composer require maatwebsite/excel
composer install --no-dev --optimize-autoloader
php artisan optimize:clear

cd /var/www/lenox-property-cicd/public
rm public
ln -s . public

sudo systemctl restart apache2.service

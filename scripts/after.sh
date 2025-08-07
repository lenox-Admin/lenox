#!/bin/bash

# Navigate to the API directory
cd /var/www/lenox-property-cicd

composer require maatwebsite/excel
composer install --no-dev --optimize-autoloader

sudo systemctl restart apache2.service
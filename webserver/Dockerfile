FROM php:7.4-apache

# Activation du mod_rewrite Apache
RUN a2enmod rewrite

# Installation de l'extension MySQL pour PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copie de l'application vulnérable
COPY app/ /var/www/html/

# Permissions larges sur uploads (INTENTIONNELLEMENT vulnérable)
RUN chmod 777 /var/www/html/uploads && \
    chown -R www-data:www-data /var/www/html

# Configuration Apache permissive (désactivation de certaines protections)
COPY conf/apache.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 80

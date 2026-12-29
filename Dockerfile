# PHP + Apache image for Render (and any other Docker host).
#
# Render has no native PHP runtime, so the service's Language must be set to
# "Docker" and this file is what it builds.
FROM php:8.2-apache

# pdo_mysql and gd are the two extensions the app needs that are not already
# in the base image; mbstring and fileinfo are built in.
RUN apt-get update \
 && apt-get install -y --no-install-recommends \
      libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" pdo_mysql gd \
 && apt-get purge -y --auto-remove libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
 && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite headers expires deflate

# The app ships .htaccess files (routing, and the rules that keep config/,
# app/ and views/ unreachable). Apache ignores them unless overrides are on.
RUN printf '<Directory /var/www/html>\n\
    Options -Indexes +FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n' > /etc/apache2/conf-available/z-app.conf \
 && a2enconf z-app \
 && printf 'ServerName localhost\n' > /etc/apache2/conf-available/z-servername.conf \
 && a2enconf z-servername

# Render assigns the port at runtime; Apache has to listen on it.
ENV PORT=10000
RUN sed -ri 's!^Listen 80$!Listen ${PORT}!' /etc/apache2/ports.conf \
 && sed -ri 's!<VirtualHost \*:80>!<VirtualHost *:${PORT}>!' \
      /etc/apache2/sites-available/000-default.conf

# Uploads must stay writable. NOTE: on Render this directory is wiped on every
# deploy unless a persistent disk is mounted at /var/www/html/assets/uploads.
COPY . /var/www/html/
RUN mkdir -p /var/www/html/assets/uploads \
 && chown -R www-data:www-data /var/www/html/assets/uploads

EXPOSE 10000

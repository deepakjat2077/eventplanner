# PHP + Apache image for Render (and any other Docker host).
#
# Render has no native PHP runtime, so the service's Language must be set to
# "Docker" and this file is what it builds.
FROM php:8.2-apache

# pdo_mysql and gd are the two extensions the app needs that are not already
# in the base image; mbstring and fileinfo are built in.
#
# The apt-mark dance is the pattern the official PHP images use. Building gd
# needs -dev packages, but plainly purging them with --auto-remove takes the
# runtime libraries (libpng, libjpeg, libfreetype) with them: dpkg has no idea
# the freshly compiled gd.so links against those. So: remember what was
# manually installed, build, then read the real linkage out of the built .so
# files and mark those libraries manual before purging the rest.
RUN set -eux; \
    savedAptMark="$(apt-mark showmanual)"; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        libpng-dev libjpeg62-turbo-dev libfreetype6-dev; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" pdo_mysql gd; \
    apt-mark auto '.*' > /dev/null; \
    [ -z "$savedAptMark" ] || apt-mark manual $savedAptMark > /dev/null; \
    ldd "$(php -r 'echo ini_get("extension_dir");')"/*.so \
        | awk '/=>/ { so = $(NF-1); if (index(so, "/usr/local/") == 1) next; \
                      gsub("^/(usr/)?", "", so); printf "*%s\n", so }' \
        | sort -u \
        | xargs -r dpkg-query --search 2>/dev/null \
        | cut -d: -f1 \
        | sort -u \
        | xargs -r apt-mark manual > /dev/null; \
    apt-get purge -y --auto-remove \
        -o APT::AutoRemove::RecommendsImportant=false; \
    rm -rf /var/lib/apt/lists/*; \
    php -m | grep -qx gd; \
    php -m | grep -qx pdo_mysql

# TLS to a managed MySQL needs a CA bundle to verify the server against.
# Installed on its own line so the purge above can never take it with it.
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends ca-certificates; \
    rm -rf /var/lib/apt/lists/*; \
    test -s /etc/ssl/certs/ca-certificates.crt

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

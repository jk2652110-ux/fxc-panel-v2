# FXC Panel — CodeIgniter 4 (PHP 8.2 + Apache) on PostgreSQL (Neon)
# NOTE: the mysqli extension is intentionally NOT installed.
# A compatibility shim (app/Compat/mysqli_pg.php) re-implements the mysqli API
# on top of PostgreSQL so the existing panel code keeps working unchanged.
FROM php:8.2-apache

# --- system libraries ---
RUN apt-get update && apt-get install -y --no-install-recommends \
      libpq-dev libicu-dev libzip-dev libonig-dev libpng-dev \
      libcurl4-openssl-dev \
      unzip curl ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# --- PHP extensions (pgsql instead of mysqli) ---
RUN docker-php-ext-install pdo_pgsql pgsql mbstring intl zip curl opcache

# --- Apache ---
RUN a2enmod rewrite headers expires

# The base image ships `<Directory /var/www/> AllowOverride None`, which makes
# Apache ignore the project's .htaccess and breaks every clean URL. Allow it.
RUN printf '<Directory /var/www/html>\n\tOptions +FollowSymLinks -Indexes\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n' \
      > /etc/apache2/conf-available/fxc-override.conf \
 && a2enconf fxc-override

# --- load the DB shim before every PHP request ---
RUN printf 'auto_prepend_file=/var/www/html/app/Compat/mysqli_pg.php\n' \
      > /usr/local/etc/php/conf.d/zz-mysqli-pg-shim.ini

# --- PHP runtime config ---
# display_errors off so notices/warnings never leak into responses; log them
# instead.
RUN printf 'display_errors=Off\nlog_errors=On\n' \
      > /usr/local/etc/php/conf.d/zz-fxc.ini

# --- app ---
WORKDIR /var/www/html
COPY . /var/www/html

# Ensure the entrypoint is executable regardless of checkout mode.
RUN chmod +x /var/www/html/docker/start.sh

# writable dirs for CodeIgniter (cache/session/logs) + uploads + the key bot,
# which writes its own json/log files next to its script.
RUN mkdir -p writable/cache writable/session writable/logs writable/uploads \
 && chown -R www-data:www-data writable uploads KeyGenerateBot \
 && chmod -R 775 writable uploads KeyGenerateBot

EXPOSE 10000
CMD ["/var/www/html/docker/start.sh"]

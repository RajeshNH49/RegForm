FROM php:8.2-apache

# Set IST timezone for consistent application timestamps
RUN echo "date.timezone = Asia/Kolkata" > /usr/local/etc/php/conf.d/timezone.ini

# Basic Apache hardening: set DirectoryIndex (PHP first) and disable directory listing
RUN printf "ServerTokens Prod\nServerSignature Off\nDirectoryIndex index.php index.html\n<Directory /var/www/html>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n</Directory>\n" > /etc/apache2/conf-available/security-custom.conf \
    && a2enconf security-custom

# Copy all project files into Apache document root (non-runtime files excluded via .dockerignore)
WORKDIR /var/www/html
COPY . /var/www/html/

# Ensure readable ownership for Apache user
RUN chown -R www-data:www-data /var/www/html

# Default port (Render / Railway may inject a custom PORT env var at runtime)
ENV PORT=80
EXPOSE 80

# Configure Apache to listen on the runtime $PORT and start in foreground
CMD ["sh", "-c", "sed -ri -e \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -ri -e \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]

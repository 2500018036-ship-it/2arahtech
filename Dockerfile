FROM php:7.4-apache

# Install ekstensi PHP yang dibutuhkan CodeIgniter
RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod rewrite headers \
    && { \
        echo 'ServerName localhost'; \
        echo 'PassEnv CI_ENV CI_SESSION_SAVE_PATH DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD DB_DRIVER'; \
        echo '<Directory /var/www/html>'; \
        echo '    AllowOverride All'; \
        echo '</Directory>'; \
    } > /etc/apache2/conf-available/portfolio.conf \
    && a2enconf portfolio \
    && { \
        echo 'upload_max_filesize=20M'; \
        echo 'post_max_size=25M'; \
        echo 'date.timezone=Asia/Jakarta'; \
    } > /usr/local/etc/php/conf.d/portfolio.ini \
    && mkdir -p /tmp/ci_sessions \
    && chown -R www-data:www-data /tmp/ci_sessions

# Folder kerja
WORKDIR /var/www/html

# Copy project ke DocumentRoot Apache
COPY . /var/www/html

# Permission folder yang bisa ditulis
RUN chown -R www-data:www-data \
    /var/www/html/application/cache \
    /var/www/html/application/logs \
    /var/www/html/uploads

EXPOSE 80

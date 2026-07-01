FROM php:7.4-apache

RUN docker-php-ext-install mysqli pdo_mysql \
	&& a2enmod rewrite headers \
	&& { \
		echo 'ServerName localhost'; \
		echo 'PassEnv CI_ENV CI_SESSION_SAVE_PATH DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD DB_DRIVER'; \
		echo 'DirectoryIndex index.php index.html'; \
		echo '<Directory /var/www/html/portfolio>'; \
		echo '    Options Indexes FollowSymLinks'; \
		echo '    AllowOverride All'; \
		echo '    Require all granted'; \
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

WORKDIR /var/www/html/portfolio

COPY . /var/www/html/portfolio

RUN chown -R www-data:www-data \
	/var/www/html/portfolio/application/cache \
	/var/www/html/portfolio/application/logs \
	/var/www/html/portfolio/uploads

EXPOSE 80

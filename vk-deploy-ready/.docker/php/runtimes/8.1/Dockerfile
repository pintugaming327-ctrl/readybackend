FROM php:8.1-fpm-alpine

# Cannot access PECL repository on NIC Internet will have to use predis instead
#RUN pecl install redis-5.1.1 && docker-php-ext-enable redis

# Install PHP Core extensions
# pcntl for package laravel/horizon
# bcmath for package consoletvs/invoices as well as laravel/framework
# exif for package unisharp/laravel-filemanager
# gd for package phpoffice/phpspreadsheet libfreetype / jpg are with gd extension
# zip for zipping / unzipping files used extensively for scorm packages.
# libzip-dev is a C library required for installing zip extension
# zlib-dev and libpng-dev are required for installing gd extension
# mysqli for ADODB (Scorm's connection) to the database
RUN apk update && apk add zlib-dev \
    libzip-dev \
    libpng-dev \
    mysql-client \
    tzdata \
    && docker-php-ext-install pdo pdo_mysql pcntl bcmath exif gd zip mysqli opcache
    
# Setting Timezone
ENV TZ="Asia/Kolkata"
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# Configure PHP
COPY .docker/php.ini $PHP_INI_DIR/conf.d/opcache.ini

# Use the default development configuration
RUN mv $PHP_INI_DIR/php.ini-development $PHP_INI_DIR/php.ini

# Create non-root user based on provided user ID
ARG HOST_UID
ARG GROUP_ID
#create a group called demo with group id as host files and add the user to that group
RUN addgroup -g $GROUP_ID --system demo
RUN adduser --disabled-password --gecos "" -G demo --uid $HOST_UID demo

# Switch to that user
USER demo
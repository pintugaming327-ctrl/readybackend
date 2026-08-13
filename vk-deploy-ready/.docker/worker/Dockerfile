FROM php:8.1-fpm-alpine

# Install Supervisor and Bash to manage php workers
# Install PHP Core extensions
# pcntl for package laravel/horizon
# bcmath for package consoletvs/invoices as well as laravel/framework
RUN apk update && apk add bash supervisor tzdata mysql-client && docker-php-ext-install pcntl bcmath pdo pdo_mysql mysqli opcache

ARG GROUP_ID
#create a group called demo with group id as host files and add the user to that group
RUN addgroup -g $GROUP_ID --system demo && addgroup root demo

# Setting Timezone
ENV TZ="Asia/Kolkata"
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# Configure PHP
COPY ./php.ini $PHP_INI_DIR/conf.d/opcache.ini

# Copy supervisord config file
COPY ./supervisord.conf /etc/supervisor/supervisord.conf

# Use the default development configuration
RUN mv $PHP_INI_DIR/php.ini-development $PHP_INI_DIR/php.ini

# Copy our script to start
COPY start.sh /usr/local/bin/start
RUN chmod +x /usr/local/bin/start

CMD ["/usr/local/bin/start"]

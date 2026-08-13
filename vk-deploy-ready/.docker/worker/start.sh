#!/bin/sh

# Start the first process
php-fpm &

supervisord -c /etc/supervisor/supervisord.conf
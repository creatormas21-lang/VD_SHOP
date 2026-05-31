FROM php:8.2-apache

# Enable Apache rewrite module (for .htaccess)
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . /var/www/html/

# Create data files if they don't exist and set proper permissions
RUN touch users.json error.log \
    && chown www-data:www-data users.json error.log \
    && chmod 664 users.json error.log

# Copy custom entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Use custom entrypoint to register webhook before starting Apache
ENTRYPOINT ["docker-entrypoint.sh"]

# Start Apache (foreground)
CMD ["apache2-foreground"]
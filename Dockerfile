FROM php:8.2-apache

# Disable conflicting MPMs - keep only mpm_prefork
RUN a2dismod mpm_event mpm_worker || true && \
    a2enmod mpm_prefork

# Install required extensions
RUN docker-php-ext-install mysqli

# Enable required modules
RUN a2enmod rewrite

WORKDIR /var/www/html

# Ensure Apache starts properly
CMD ["apache2-foreground"]

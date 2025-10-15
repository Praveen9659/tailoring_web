# Use official PHP + Apache image
FROM php:8.2-apache

# Enable PHP extensions (if your project uses MySQL)
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copy project files into the Apache web root
COPY . /var/www/html/

# Expose Render’s default port
EXPOSE 10000

# Start Apache in the foreground
CMD ["apache2-foreground"]

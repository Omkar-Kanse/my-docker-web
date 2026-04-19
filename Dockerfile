# Use a highly trusted, lightweight Nginx + PHP image
FROM trafex/php-nginx:latest

# The directory where this specific image looks for code
WORKDIR /var/www/html

# Copy your index.php into the container
COPY index.php .

# This image runs on port 8080 by default internally
EXPOSE 8080
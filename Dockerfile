FROM php:8.2-apache

# Habilitar el módulo rewrite de Apache para URLs amigables
RUN a2enmod rewrite

# Copiar el código fuente a la carpeta raíz web de Apache
COPY ./src /var/www/html/

EXPOSE 80
#Imagen oficial de PHP con el servidor Apache
FROM php:8.4-apache
#Extensión de PHP para conectar MySQL usando mysqli
RUN docker-php-ext-install mysqli
#Copia la web dentro de la carpeta de Apache
COPY web/ /var/www/html

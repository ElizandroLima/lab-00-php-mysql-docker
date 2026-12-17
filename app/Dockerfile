FROM php:8.4-apache

# Extensão para o PHP conversar com o MySQL via PDO
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

WORKDIR /var/www/html

# Em produção o código vai dentro da imagem.
# Localmente o docker-compose monta ./src por cima para editar sem rebuild.
COPY src/ /var/www/html/

EXPOSE 80

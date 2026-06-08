# Usa a imagem oficial do PHP com Apache integrado
FROM php:8.2-apache

# Copia todos os arquivos do seu projeto para a pasta do servidor Apache
COPY . /var/www/html/

# Dá permissão para o Apache ler os arquivos corretamente
RUN chown -R www-data:www-data /var/www/html

# Expõe a porta padrão da web
EXPOSE 80

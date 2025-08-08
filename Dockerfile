FROM php:8.1-apache

# 必要なら mod_rewrite を有効化
RUN a2enmod rewrite

# アプリを配置
WORKDIR /var/www/html
COPY . /var/www/html/

EXPOSE 80

# 省略可：このイメージは既に apache2-foreground が CMD
CMD ["apache2-foreground"]

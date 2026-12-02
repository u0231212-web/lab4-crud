FROM php:8.3-apache

# Драйвер PDO для MySQL (у базовому образі його немає)
RUN docker-php-ext-install pdo_mysql

# Показувати помилки лише в розробці; у продакшені вимкнути
RUN echo "display_errors=On\nerror_reporting=E_ALL" > /usr/local/etc/php/conf.d/dev.ini

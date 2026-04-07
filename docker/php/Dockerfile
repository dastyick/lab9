FROM php:8.2-fpm

# Установка расширений PHP
RUN docker-php-ext-install pdo pdo_mysql

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Рабочая директория
WORKDIR /var/www/html

# Копирование backend файлов
COPY ./backend /var/www/html/backend

# Установка прав
RUN chown -R www-data:www-data /var/www/html/backend

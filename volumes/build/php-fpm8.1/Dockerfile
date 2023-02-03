# Для начала указываем исходный образ, он будет использован как основа
FROM php:8.1-fpm

# RUN выполняет идущую за ней команду в контексте нашего образа.
# В данном случае мы установим некоторые зависимости и модули PHP.
# Для установки модулей используем команду docker-php-ext-install.
# На каждый RUN создается новый слой в образе, поэтому рекомендуется объединять команды.
# RUN apt-get update && apt-get install -y \
#         curl \
#         wget \
#         git \
#         libicu-dev \
#         libzip-dev \
#         libfreetype6-dev \
#         libjpeg62-turbo-dev \
        # libedit-dev \
        # libmcrypt-dev \
        # libpng12-dev \
    # && pecl update-channels \
    # && pecl install mcrypt-1.0.5 \
    # && docker-php-ext-enable mcrypt \
    # && docker-php-ext-install -j$(nproc) intl iconv mysqli pdo_mysql zip \
    # && docker-php-ext-install -j$(nproc) gd

RUN set -eux; \
    apt-get update; \
    apt-get upgrade -y; \
    apt-get install -y \
            curl \
            wget \
            git \
            libicu-dev \
            libzip-dev \
            libmemcached-dev \
            libz-dev \
            libpq-dev \
            libjpeg-dev \
            libpng-dev \
            libfreetype6-dev \
            libssl-dev \
            libwebp-dev \
            libxpm-dev \
            libmcrypt-dev \
            libonig-dev; \
    rm -rf /var/lib/apt/lists/*

RUN set -eux; \
    docker-php-ext-install intl; \
    docker-php-ext-install iconv; \
    docker-php-ext-install zip; \
    # Install the PHP pdo_mysql extention
    docker-php-ext-install mysqli; \
    docker-php-ext-install pdo_mysql; \
    docker-php-ext-install pgsql; \
    docker-php-ext-install pdo_pgsql; \
    # Install the PHP gd library
    docker-php-ext-configure gd \
            --prefix=/usr \
            --with-jpeg \
            --with-webp \
            --with-xpm \
            --with-freetype; \
    docker-php-ext-install gd;
    
# Куда же без composer'а.
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Указываем рабочую директорию для PHP
WORKDIR /var/www

# Запускаем контейнер
# Из документации: The main purpose of a CMD is to provide defaults for an executing container. These defaults can include an executable, 
# or they can omit the executable, in which case you must specify an ENTRYPOINT instruction as well.
CMD ["php-fpm"]
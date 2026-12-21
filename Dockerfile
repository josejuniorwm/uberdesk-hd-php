# Fixamos a versão "bookworm" (Debian 12) na imagem do PHP 8.3 com Apache.
# Motivo: o Debian 13 (Trixie), usado na tag genérica, removeu o pacote libc-client-dev
# necessário para compilar a extensão nativa de IMAP.
FROM php:8.3-apache-bookworm

# Define o diretório padrão de trabalho dentro do container
WORKDIR /var/www/html

# Instala dependências do sistema operacional Linux (Debian 12):
# - git, unzip, curl: exigidos pelo Composer (gerenciador de pacotes do PHP)
# - libc-client-dev e libkrb5-dev: bibliotecas obrigatórias para compilar a extensão IMAP
# - libzip-dev e libonig-dev: exigidos por extensões internas do Laravel
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libonig-dev \
    libc-client-dev \
    libkrb5-dev \
    && rm -rf /var/lib/apt/lists/*

# Configura e instala a extensão IMAP (usada para ler ticket_open@uberdesk.com.br com SSL/TLS)
RUN docker-php-ext-configure imap --with-kerberos --with-imap-ssl \
    && docker-php-ext-install imap

# Instala as demais extensões PHP necessárias para o UberDesk:
# - pdo_mysql: driver de conexão com o banco MySQL (equivalente ao MySQL Connector/JDBC)
# - mbstring e zip: manipulação de strings UTF-8 e pacotes do Laravel
# - pcntl: controle de processos (essencial para as filas assíncronas de e-mail no futuro)
RUN docker-php-ext-install pdo_mysql mbstring zip pcntl

# Copia o binário oficial do Composer para dentro do container
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Habilita o módulo mod_rewrite do Apache para que todas as rotas (ex: /chamados/1/detalhes)
# sejam redirecionadas corretamente para o arquivo index.php do Laravel
RUN a2enmod rewrite

# REGRA DE SEGURANÇA DO LARAVEL:
# Muda a pasta pública do Apache de /var/www/html para /var/www/html/public.
# Isso impede que qualquer pessoa acesse arquivos sensíveis como o .env pelo navegador.
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Expõe a porta padrão HTTP do Apache dentro do container
EXPOSE 80
# Usa a imagem oficial do Ubuntu
FROM ubuntu:latest

# Evita prompts interativos durante a instalação
ARG DEBIAN_FRONTEND=noninteractive

# Atualiza pacotes e instala Apache + PHP
RUN apt update && apt install -y apache2 php libapache2-mod-php libcurl4-openssl-dev php-cli php-mysql unzip curl nano git php-pgsql

# Download and Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Ativa o módulo de reescrita do Apache
RUN a2enmod rewrite

# Define permissões da pasta web
RUN chown -Rf www-data:www-data /var/www/html

# Remove index.html | default file of Ubuntu/Apache
RUN rm -f /var/www/html/index.html

# Add link symbolic to project
RUN ln -sf /home/ubuntu/podio_sync_updater/public/ /var/www/html/podio_sync_updater

# Permissions of link symbolic
RUN chown -Rf www-data:www-data /var/www/html/podio_sync_updater
# deu erro RUN chmod -Rf 755 /var/www/html/podio_sync_updater

# Permissions for folder Ubuntu
RUN chmod -Rf 755 /home/ubuntu/

# Add folder to git directory as "SAFE"
RUN git config --global --add safe.directory /home/ubuntu/podio_sync_updater

# Run coposer at project, to create the folder vendor
#RUN composer update /home/ubuntu/podio_sync_updater
# Instala as dependências do Composer dentro do projeto
#RUN composer install --no-dev --optimize-autoloader
# correr no final de tudo criado: composer install --no-dev --optimize-autoloader

# Permissions to project
# deu erro RUN chown -Rf ubuntu:ubuntu /home/ubuntu/podio_sync_updater
# deu erro RUN chmod -Rf 755 /home/ubuntu/podio_sync_updater


# Define a pasta do projeto como diretório de trabalho
WORKDIR /home/ubuntu/podio_sync_updater

# Copia os arquivos do projeto para dentro do container
COPY . /home/ubuntu/podio_sync_updater

# Instala as dependências do Composer no projeto
#RUN composer install --no-dev --optimize-autoloader
#RUN composer install --no-dev --optimize-autoloader
RUN cd /home/ubuntu/podio_sync_updater/;composer update

# Copy  Apache configs to the container
COPY patch/000-default.conf /etc/apache2/sites-available/000-default.conf

# Habilitar o site e reiniciar o Apache
RUN a2ensite 000-default.conf   #&& service apache2 restart

# Expõe a porta 80 (HTTP)
EXPOSE 80

# Inicia o Apache em foreground
CMD ["apachectl", "-D", "FOREGROUND"]

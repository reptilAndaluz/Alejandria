# Biblioteca (Alejandría) — Guía de instalación en AWS con Ubuntu

Aplicación web desarrollada en **Laravel** para la gestión de autores y libros desde un panel de administración con autenticación y control de acceso por roles.

---

## 1. Requisitos previos en AWS EC2

1. Crear una instancia **EC2** con **Ubuntu Server** (22.04 LTS / 24.04 LTS o superior).
2. Configurar las reglas de entrada del **Security Group**:
   - **SSH** (puerto `22`) — restringido a tu IP.
   - **HTTP** (puerto `80`) — `0.0.0.0/0`.
   - **HTTPS** (puerto `443`) — `0.0.0.0/0` *(recomendado si configuras SSL)*.
3. Conectarse por SSH a la instancia:
   ```bash
   ssh -i tu-clave.pem ubuntu@<IP_PUBLICA_EC2>
   ```

---

## 2. Instalar Apache, PHP, Composer, MySQL y Git

Actualiza el sistema e instala los paquetes necesarios (Laravel 13 requiere **PHP 8.3 o superior**):

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y apache2 mysql-server git unzip curl
sudo apt install -y php libapache2-mod-php php-cli php-mysql php-xml php-mbstring php-curl php-zip php-bcmath php-intl
```

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

Comprueba la versión de PHP:

```bash
php -v
```

Instala **Composer** globalmente:

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer -V
```

Activa el módulo `rewrite` de Apache:

```bash
sudo a2enmod rewrite
sudo systemctl enable --now apache2 mysql
```

---

## 3. Crear la base de datos y usuario en MySQL

*(Opcional pero recomendado en producción: ejecuta `sudo mysql_secure_installation` primero.)*

Accede a MySQL y crea la base de datos `biblioteca` junto con un usuario dedicado (sustituye `TU_CONTRASEÑA_SEGURA` por una contraseña fuerte):

```bash
sudo mysql -e "
CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'biblioteca_user'@'localhost' IDENTIFIED BY 'TU_CONTRASEÑA_SEGURA';
CREATE USER IF NOT EXISTS 'biblioteca_user'@'127.0.0.1' IDENTIFIED BY 'TU_CONTRASEÑA_SEGURA';
GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca_user'@'localhost';
GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca_user'@'127.0.0.1';
FLUSH PRIVILEGES;
"
```

---

## 4. Clonar el proyecto e instalar dependencias

```bash
cd /var/www/html
sudo git clone https://github.com/reptilAndaluz/Alejandria.git biblioteca
sudo chown -R ubuntu:www-data /var/www/html/biblioteca
cd /var/www/html/biblioteca
composer install --no-dev --optimize-autoloader
```

*(Si vas a ejecutar pruebas en el servidor, omite `--no-dev` en `composer install`.)*

---

## 5. Configurar el entorno (`.env`)

Copia la plantilla de entorno y genera la clave de la aplicación:

```bash
cp .env.example .env
php artisan key:generate
```

Edita `.env` (`nano .env`) y ajusta al menos las siguientes variables:

```env
APP_NAME=Biblioteca
APP_ENV=production
APP_DEBUG=false
APP_URL=http://<TU_DOMINIO_O_IP_EC2>

APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_ES

ADMIN_NAME="Administrador"
ADMIN_EMAIL=admin@biblioteca.es
ADMIN_PASSWORD=CAMBIA_ESTA_CONTRASEÑA

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=biblioteca_user
DB_PASSWORD=TU_CONTRASEÑA_SEGURA
```

---

## 6. Ejecutar migraciones y crear el usuario administrador

```bash
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder --force
```

Optimiza las cachés de Laravel para producción:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 7. Configurar permisos de almacenamiento

Apache (`www-data`) necesita permisos de escritura en `storage` y `bootstrap/cache`:

```bash
sudo chown -R ubuntu:www-data /var/www/html/biblioteca
sudo chmod -R 775 /var/www/html/biblioteca/storage /var/www/html/biblioteca/bootstrap/cache
```

---

## 8. Configurar el VirtualHost de Apache

Crea el archivo `/etc/apache2/sites-available/biblioteca.conf`:

```bash
sudo nano /etc/apache2/sites-available/biblioteca.conf
```

Con el siguiente contenido (cambia `ServerName` por tu dominio o IP pública de EC2):

```apache
<VirtualHost *:80>
    ServerName tu-dominio-o-ip
    DocumentRoot /var/www/html/biblioteca/public

    <Directory /var/www/html/biblioteca/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/biblioteca-error.log
    CustomLog ${APACHE_LOG_DIR}/biblioteca-access.log combined
</VirtualHost>
```

Habilita el sitio, deshabilita el sitio por defecto (si no usas otros proyectos en `/var/www/html`) y recarga Apache:

```bash
sudo a2ensite biblioteca.conf
sudo a2dissite 000-default.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
```

### HTTPS opcional con Let's Encrypt (si dispones de dominio)

```bash
sudo apt install -y certbot python3-certbot-apache
sudo certbot --apache -d tu-dominio.com
```

Recuerda actualizar `APP_URL=https://tu-dominio.com` en `.env` y ejecutar `php artisan config:cache`.

---

## 9. Verificación y acceso

1. Abre en el navegador `http://<TU_DOMINIO_O_IP_EC2>/` para ver la portada.
2. Accede a `/login` e inicia sesión con las credenciales configuradas en `ADMIN_EMAIL` y `ADMIN_PASSWORD`.
3. Tras iniciar sesión serás redirigido automáticamente a `/admin`, con acceso a:
   - **Panel** (`/admin`)
   - **Autores** (`/autor`, `/autor/create`)
   - **Libros** (`/libro`, `/libro/create`)

---


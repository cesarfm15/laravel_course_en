# Proyecto Laravel 10 con Docker (sin Sail)

### 🧱 Tecnologías
- PHP 8.2 + Apache
- Composer 2.5.1
- Node.js 20.19.4
- Laravel 10
- Docker & Docker Compose

### 🚀 Instrucciones para levantar el proyecto

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/usuario/laravel-docker.git
   cd laravel-docker

    docker-compose up -d

    docker exec -it laravel_app composer install

    cp src/.env.example src/.env

    docker exec -it laravel_app php artisan key:generate

    http://localhost:8080

    ```
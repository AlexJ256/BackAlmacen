API REST Laravel 11

## Requisitos
- PHP
- Composer

## Como instalar

Clonar el repositorio:
   `git clone <url-del-repo>`
Instalar dependencias:
   `composer install`
Generar key de aplicación:
   `php artisan key:generate`

## Ejecutar
Ejecutar migraciones:
   `php artisan migrate`
Para levantar el servidor localmente:
    `php artisan serve`
El servidor estara en `http://localhost:8000`

## Endpoints
GET 
Lista todos los productos
'/api/productos'

POST
Crea un nuevo producto  
'/api/productos'

GET 
Obtiene detalle de un producto
'/api/productos/{id}'

PUT 
Actualiza un producto existente
'/api/productos/{id}'

DELETE 
Elimina un producto 
'/api/productos/{id}'


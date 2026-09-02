# Middleware de edad en Laravel

Ejercicio de Laravel 12 con un middleware propio que controla el acceso a una ruta según la edad recibida.

La ruta protegida es `/adultos` y espera el parámetro `age`:

```text
/adultos?age=20
```

Si la edad es menor de 18 años o no se envía, responde con un estado `403`. Si es válida, la petición continúa hasta la ruta.

## Ejecutar el proyecto

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

La página inicial incluye enlaces para probar los tres casos.

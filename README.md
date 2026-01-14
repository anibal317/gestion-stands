# Gestion Stands

Este paquete proporciona gestión de stands/zonas con backend API y frontend React.

## Instalación

1. Instala el paquete: `composer require vendor/gestion-stands`
2. Registra el provider en `config/app.php`:
   ```php
   Vendor\GestionStands\GestionStandsServiceProvider::class,
   ```
3. Publica la config: `php artisan vendor:publish --provider="Vendor\GestionStands\GestionStandsServiceProvider" --tag=config`
4. Ejecuta migraciones: `php artisan migrate`
5. Ejecuta el seeder para datos por defecto: `php artisan db:seed --class=Vendor\\GestionStands\\Database\\Seeders\\GestionStandsSeeder`
6. Crea el enlace de storage: `php artisan storage:link`

## Uso

- API disponible en `/api/planos`, `/api/zonas`, `/api/reservas`
- Página de zonas en `/zones` (requiere frontend React)

Para el frontend, ejecuta el proyecto zones por separado y configura la API base en el config del paquete.

## Configuración

Edita `config/gestion-stands.php` para cambiar la URL base de la API y los middleware de protección. Por defecto, usa `['auth']` para requerir autenticación.

Ejemplo para permisos específicos:
```php
'middleware' => ['auth', 'can:manage-stands'],
```
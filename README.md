# sms-productos — Menú y Productos (Restaurante XYZ)

Puerto: `http://127.0.0.1:8003` — Base propia: `db_restaurante_productos` + lectura `db_restaurante_auth`.

Stack: PHP 8+ • Slim 4 • Eloquent • Composer • phpdotenv.

## Instalación

```bat
cd sms-productos
composer install --no-interaction
composer dump-autoload
```

> Si `composer` no está en el PATH, usa `C:\xampp\php\composer.bat`.

Importar `database/schema.sql` (crea `db_restaurante_productos` con `categorias`, `productos` y semillas: Entradas/Bebidas/Platos fuertes/Postres + 3 productos).

## Variables .env

```
DB_DATABASE=db_restaurante_productos
AUTH_DB_DATABASE=db_restaurante_auth
```

`vendor/`, `composer.lock` y `.env` están en `.gitignore`.

## Encendido

```bat
php -S 127.0.0.1:8003 -t public
```

> Si `php` no está en el PATH, usa `C:\xampp\php\php.exe`.

Todas las rutas exigen `Authorization: Bearer <token>` (token de `sms-auth :8001`).

## Endpoints

- `GET /categorias` (ambos roles) — orden `nombre ASC`
- `GET /productos?categoria_id=2&disponible=1&buscar=hamburguesa` (ambos roles, con `categoria` incluida)
- `GET /productos/{id}` (ambos roles, con `categoria`)
- `POST /productos` solo admin `201/400/403/404/409` — `{"nombre":"Jugo de Mango","descripcion":"...","precio":9500,"disponible":true,"categoria_id":2}`
- `PUT /productos/{id}` solo admin — mismas validaciones excluyendo el propio id
- `DELETE /productos/{id}` solo admin — elimina del catálogo

Validaciones: `nombre` no vacío (`400`) y único sin mayúsculas (`409`), `precio > 0` (`400`), `categoria_id` existe (`404`), `disponible` booleano (default `true`).

## Estructura

```
sms-productos/
├── composer.json, .env.example, database/schema.sql
├── public/index.php (LIFO)
└── app/
    ├── Config/database.php (default + auth) + cors.php
    ├── Routes/api.php (lectura auth, escritura soloAdmin)
    ├── Middleware/AuthMiddleware.php + RoleMiddleware.php (403)
    ├── Contracts/ProductoServiceInterface.php
    ├── Controllers/CategoriaController.php + ProductoController.php
    ├── Services/ProductoService.php
    ├── Models/Categoria.php + Producto.php (belongsTo/hasMany)
    └── Support/JsonResponse.php + ErrorHandler.php
```

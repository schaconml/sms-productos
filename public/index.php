<?php
date_default_timezone_set('America/Bogota');

use App\Controllers\CategoriaController;
use App\Controllers\ProductoController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Services\ProductoService;
use App\Support\ErrorHandler;
use App\Support\JsonResponse;
use Dotenv\Dotenv;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

// Carga variables .env (DB_DATABASE=db_restaurante_productos + AUTH_DB_DATABASE)
Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();

require __DIR__ . '/../app/Config/database.php';

// Ensamblaje de dependencias: el servicio entra a los controladores por constructor (DIP)
$json = new JsonResponse();
$servicio = new ProductoService();
$catCtrl = new CategoriaController($servicio, $json);
$prodCtrl = new ProductoController($servicio, $json);

// Middlewares en orden LIFO: el ultimo que se agrega es el primero que se ejecuta
$app = AppFactory::create();
$fabrica = $app->getResponseFactory();

$auth = new AuthMiddleware($json, $fabrica);
$soloAdmin = new RoleMiddleware($json, $fabrica, ['administrador']);

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();

$rutas = require __DIR__ . '/../app/Routes/api.php';
$rutas($app, $catCtrl, $prodCtrl, $auth, $soloAdmin);

$cors = require __DIR__ . '/../app/Config/cors.php';
$cors($app);

$errores = $app->addErrorMiddleware(true, true, true);
$errores->setDefaultErrorHandler(new ErrorHandler($json, $fabrica));

$app->run();

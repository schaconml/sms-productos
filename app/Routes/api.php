<?php

use App\Controllers\CategoriaController;
use App\Controllers\ProductoController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use Slim\App;

// Solo relaciona cada ruta con su metodo; sin logica propia
// Lecturas para ambos roles; escritura solo administrador
return function (
    App $app,
    CategoriaController $categorias,
    ProductoController $productos,
    AuthMiddleware $auth,
    RoleMiddleware $soloAdmin
): void {
    $app->get('/categorias', [$categorias, 'listar'])->add($auth);

    $app->get('/productos', [$productos, 'listar'])->add($auth);
    $app->get('/productos/{id:[0-9]+}', [$productos, 'obtener'])->add($auth);
    $app->post('/productos', [$productos, 'crear'])->add($soloAdmin)->add($auth);
    $app->put('/productos/{id:[0-9]+}', [$productos, 'actualizar'])->add($soloAdmin)->add($auth);
    $app->delete('/productos/{id:[0-9]+}', [$productos, 'eliminar'])->add($soloAdmin)->add($auth);
};

<?php

namespace App\Controllers;

use App\Contracts\ProductoServiceInterface;
use App\Exceptions\ReglaNegocioException;
use App\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

// Solo lectura de categorias (ambos roles)
class CategoriaController
{
    public function __construct(
        private ProductoServiceInterface $servicio,
        private JsonResponse $json
    ) {
    }

    // GET /categorias
    public function listar(Request $request, Response $response): Response
    {
        try {
            $data = $this->servicio->listarCategorias();
        } catch (ReglaNegocioException $e) {
            return $this->json->error($response, $e->getMessage(), $e->getCode());
        }

        return $this->json->exito($response, 'Listado de categorias', $data);
    }
}

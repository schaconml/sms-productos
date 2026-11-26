<?php

namespace App\Controllers;

use App\Contracts\ProductoServiceInterface;
use App\Exceptions\ReglaNegocioException;
use App\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

// Traduce HTTP a llamadas del servicio y de vuelta a JSON (sin reglas de negocio)
class ProductoController
{
    public function __construct(
        private ProductoServiceInterface $servicio,
        private JsonResponse $json
    ) {
    }

    // GET /productos?categoria_id=&disponible=&buscar=
    public function listar(Request $request, Response $response): Response
    {
        $q = $request->getQueryParams();

        $filtros = [
            'categoria_id' => $q['categoria_id'] ?? null,
            'disponible' => $q['disponible'] ?? null,
            'buscar' => isset($q['buscar']) && is_string($q['buscar']) ? $q['buscar'] : null,
        ];

        return $this->ejecutar($response, 'Listado de productos', fn() => $this->servicio->listarProductos($filtros));
    }

    // GET /productos/{id}
    public function obtener(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];

        return $this->ejecutar($response, 'Producto encontrado', fn() => $this->servicio->obtener($id));
    }

    // POST /productos (solo administrador por RoleMiddleware)
    public function crear(Request $request, Response $response): Response
    {
        $datos = $this->leerCuerpo($request);

        return $this->ejecutar($response, 'Producto creado correctamente', fn() => $this->servicio->crear($datos), 201);
    }

    // PUT /productos/{id} (solo administrador por RoleMiddleware)
    public function actualizar(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $datos = $this->leerCuerpo($request);

        return $this->ejecutar($response, 'Producto actualizado correctamente', fn() => $this->servicio->actualizar($id, $datos));
    }

    // DELETE /productos/{id} (solo administrador por RoleMiddleware)
    public function eliminar(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];

        return $this->ejecutar($response, 'Producto eliminado correctamente', function () use ($id) {
            $this->servicio->eliminar($id);
            return null;
        });
    }

    // Devuelve el cuerpo JSON como arreglo (vacio si no vino o no era valido)
    private function leerCuerpo(Request $request): array
    {
        $cuerpo = $request->getParsedBody();

        return is_array($cuerpo) ? $cuerpo : [];
    }

    // Corre la accion del servicio y convierte errores de dominio en JSON de error
    private function ejecutar(Response $response, string $mensaje, callable $accion, int $estado = 200): Response
    {
        try {
            $data = $accion();
        } catch (ReglaNegocioException $e) {
            return $this->json->error($response, $e->getMessage(), $e->getCode());
        }

        return $this->json->exito($response, $mensaje, $data, $estado);
    }
}

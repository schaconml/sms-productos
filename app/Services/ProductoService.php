<?php

namespace App\Services;

use App\Contracts\ProductoServiceInterface;
use App\Exceptions\ConflictoException;
use App\Exceptions\NoEncontradoException;
use App\Exceptions\SolicitudInvalidaException;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

// Reglas del menu: nombre unico, precio > 0, categoria existente
class ProductoService implements ProductoServiceInterface
{
    // Todas las categorias ordenadas por nombre ASC
    public function listarCategorias(): Collection
    {
        return Categoria::query()->orderBy('nombre')->get();
    }

    // Productos con categoria y filtros opcionales categoria_id, disponible, buscar
    public function listarProductos(array $filtros): Collection
    {
        $consulta = Producto::with('categoria')->orderBy('id');

        if (!empty($filtros['categoria_id'])) {
            $consulta->where('categoria_id', (int) $filtros['categoria_id']);
        }

        if (isset($filtros['disponible']) && $filtros['disponible'] !== '' && $filtros['disponible'] !== null) {
            $consulta->where('disponible', $this->aBooleano($filtros['disponible']));
        }

        if (!empty($filtros['buscar'])) {
            $consulta->where('nombre', 'LIKE', '%' . $filtros['buscar'] . '%');
        }

        return $consulta->get();
    }

    // Un producto con su categoria
    public function obtener(int $id): Producto
    {
        $producto = Producto::with('categoria')->find($id);

        if ($producto === null) {
            throw new NoEncontradoException('Producto no encontrado');
        }

        return $producto;
    }

    // Crea producto validando nombre unico, precio y categoria
    public function crear(array $datos): Producto
    {
        $nombre = trim((string) ($datos['nombre'] ?? ''));
        if ($nombre === '') {
            throw new SolicitudInvalidaException('El nombre del producto es obligatorio');
        }

        $this->validarNombreUnico($nombre);

        $precio = $this->validarPrecio($datos['precio'] ?? null);
        $categoriaId = $this->validarCategoria($datos['categoria_id'] ?? null);

        return Producto::create([
            'nombre' => $nombre,
            'descripcion' => $datos['descripcion'] ?? null,
            'precio' => $precio,
            'disponible' => array_key_exists('disponible', $datos) ? $this->aBooleano($datos['disponible']) : true,
            'categoria_id' => $categoriaId,
        ]);
    }

    // Actualiza con las mismas validaciones, excluyendo el propio id en unicidad
    public function actualizar(int $id, array $datos): Producto
    {
        $producto = $this->obtener($id);

        if (array_key_exists('nombre', $datos)) {
            $nombre = trim((string) $datos['nombre']);
            if ($nombre === '') {
                throw new SolicitudInvalidaException('El nombre del producto no puede estar vacio');
            }
            $this->validarNombreUnico($nombre, $id);
            $producto->nombre = $nombre;
        }

        if (array_key_exists('descripcion', $datos)) {
            $producto->descripcion = $datos['descripcion'];
        }

        if (array_key_exists('precio', $datos)) {
            $producto->precio = $this->validarPrecio($datos['precio']);
        }

        if (array_key_exists('disponible', $datos)) {
            $producto->disponible = $this->aBooleano($datos['disponible']);
        }

        if (array_key_exists('categoria_id', $datos)) {
            $producto->categoria_id = $this->validarCategoria($datos['categoria_id']);
        }

        $producto->save();

        return $producto->fresh('categoria');
    }

    // Elimina el producto del catalogo
    public function eliminar(int $id): void
    {
        $producto = $this->obtener($id);
        $producto->delete();
    }

    // Nombre unico sin distinguir mayusculas (409 si existe)
    private function validarNombreUnico(string $nombre, ?int $excluirId = null): void
    {
        $consulta = Producto::whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)]);

        if ($excluirId !== null) {
            $consulta->where('id', '!=', $excluirId);
        }

        if ($consulta->exists()) {
            throw new ConflictoException('Ya existe un producto con ese nombre');
        }
    }

    // Precio numerico mayor a cero (400 si falla)
    private function validarPrecio(mixed $precio): float
    {
        if (!is_numeric($precio) || (float) $precio <= 0) {
            throw new SolicitudInvalidaException('El precio debe ser mayor a cero');
        }

        return (float) $precio;
    }

    // La categoria debe existir (404 si no)
    private function validarCategoria(mixed $categoriaId): int
    {
        $id = filter_var($categoriaId, FILTER_VALIDATE_INT);

        if ($id === false || $id < 1 || Categoria::find($id) === null) {
            throw new NoEncontradoException('Categoria no encontrada');
        }

        return $id;
    }

    // Convierte 1/0/true/false/"1"/"0" a booleano
    private function aBooleano(mixed $valor): bool
    {
        if (is_bool($valor)) {
            return $valor;
        }

        if (is_string($valor)) {
            $valor = strtolower(trim($valor));
            if (in_array($valor, ['1', 'true', 'si', 'sí'], true)) {
                return true;
            }
            if (in_array($valor, ['0', 'false', 'no'], true)) {
                return false;
            }
        }

        return (bool) $valor;
    }
}

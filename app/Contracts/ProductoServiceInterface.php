<?php

namespace App\Contracts;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

// Operaciones del menu que los controladores necesitan (SOLID: ISP + DIP)
interface ProductoServiceInterface
{
    // Lista categorias ordenadas por nombre ASC
    public function listarCategorias(): Collection;

    // Lista productos con categoria; filtros: categoria_id, disponible, buscar
    public function listarProductos(array $filtros): Collection;

    public function obtener(int $id): Producto;

    public function crear(array $datos): Producto;

    public function actualizar(int $id, array $datos): Producto;

    public function eliminar(int $id): void;
}

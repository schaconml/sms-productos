<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

// Modelo de la tabla productos (cada producto pertenece a una categoria)
class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = ['nombre', 'descripcion', 'precio', 'disponible', 'categoria_id'];

    protected $casts = [
        'precio' => 'float',
        'disponible' => 'boolean',
        'categoria_id' => 'integer',
    ];

    // Relacion con la categoria (se usa en listar/obtener con with('categoria'))
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Las fechas salen como "2026-12-04 10:00:00" y no en formato ISO
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}

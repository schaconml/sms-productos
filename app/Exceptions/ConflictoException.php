<?php

namespace App\Exceptions;

// Nombre duplicado (409)
class ConflictoException extends ReglaNegocioException
{
    public function __construct(string $mensaje)
    {
        parent::__construct($mensaje, 409);
    }
}

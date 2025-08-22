<?php

namespace App\Models;

use CodeIgniter\Model;

class Producto extends Model
{
    protected $table      = 'productos';
    protected $primaryKey = 'productoId';
    protected $allowedFields = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'categoriaId',
        'marcaId',
        'activo'
    ];
}

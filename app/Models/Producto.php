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
        'imagen',       // ← ¡FALTABA ESTE CAMPO!
        'activo'
    ];
    
    // Opcional: agregar validaciones
    protected $validationRules = [
        'nombre'     => 'required|min_length[3]|max_length[150]',
        'precio'     => 'required|decimal',
        'stock'      => 'required|integer',
        'categoriaId' => 'required',
        'marcaId'    => 'required'
    ];
    
    protected $validationMessages = [
        'nombre' => [
            'required' => 'El nombre del producto es obligatorio',
            'min_length' => 'El nombre debe tener al menos 3 caracteres'
        ],
        'precio' => [
            'required' => 'El precio es obligatorio',
            'decimal' => 'El precio debe ser un número válido'
        ]
    ];
}
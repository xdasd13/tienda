<?php

namespace App\Models;

use CodeIgniter\Model;

class Categoria extends Model
{
    protected $table      = 'categorias';
    protected $primaryKey = 'categoriaId';
    protected $allowedFields = ['nombre', 'descripcion'];
}

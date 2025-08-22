<?php

namespace App\Models;

use CodeIgniter\Model;

class Marca extends Model
{
    protected $table      = 'marcas';
    protected $primaryKey = 'marcaId';
    protected $allowedFields = ['nombre', 'descripcion'];
}

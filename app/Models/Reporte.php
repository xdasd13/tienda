<?php

namespace App\Models;

use CodeIgniter\Model;

class Reporte extends Model
{
    protected $table      = 'reportes';
    protected $primaryKey = 'reporteId';
    protected $allowedFields = [
        'titulo',
        'descripcion',
        'tipoReporte',
        'archivoUrl',
        'fechaGeneracion',
        'generadoPorSistema'
    ];
    
    protected $useTimestamps = false;
}
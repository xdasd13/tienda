<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Reporte;
use App\Models\Producto;

class ReporteController extends BaseController
{
    public function index()
    {
        $reporteModel = new Reporte();
        
        // Obtener todos los reportes ordenados por fecha más reciente
        $reportes = $reporteModel->orderBy('fechaGeneracion', 'DESC')->findAll();
        
        $data = [
            'reportes' => $reportes,
            'header' => view('Layouts/header'),
            'footer' => view('Layouts/footer')
        ];
        
        return view('reportes/reporte', $data);
    }
    
    public function generar()
    {
        $reporteModel = new Reporte();
        $productoModel = new Producto();
        
        // Validar entrada
        $rules = [
            'titulo' => 'required|min_length[5]|max_length[150]',
            'tipoReporte' => 'required|in_list[inventario,ventas,compras]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Obtener todos los productos
        $incluirInactivos = $this->request->getPost('incluirInactivos');
        $productos = $incluirInactivos ? 
            $productoModel->findAll() : 
            $productoModel->where('activo', true)->findAll();
        
        // Calcular stock total
        $stockTotal = 0;
        foreach ($productos as $producto) {
            $stockTotal += $producto['stock'];
        }
        
        // Generar archivo HTML
        $htmlFilename = $this->generarHTMLReporte($productos, $stockTotal, $this->request->getPost('titulo'));
        
        // Guardar reporte en base de datos
        $reporteData = [
            'titulo' => $this->request->getPost('titulo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'tipoReporte' => $this->request->getPost('tipoReporte'),
            'archivoUrl' => $htmlFilename,
            'generadoPorSistema' => false
        ];
        
        $reporteModel->insert($reporteData);
        
        return redirect()->to(base_url('reportes'))->with('success', 'Reporte generado correctamente');
    }
    
    private function generarHTMLReporte($productos, $stockTotal, $titulo)
    {
        // Crear directorio si no existe
        $reportsDir = WRITEPATH . 'uploads/reportes/';
        if (!is_dir($reportsDir)) {
            mkdir($reportsDir, 0777, true);
        }
        
        // Generar nombre único para el archivo
        $filename = 'reporte_' . date('Ymd_His') . '.html';
        $filepath = $reportsDir . $filename;
        
        // Generar contenido HTML
        $htmlContent = $this->buildHTMLContent($productos, $stockTotal, $titulo);
        
        // Guardar archivo
        file_put_contents($filepath, $htmlContent);
        
        return 'uploads/reportes/' . $filename;
    }
    
    private function buildHTMLContent($productos, $stockTotal, $titulo)
    {
        return '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($titulo) . '</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            color: #333; 
            background-color: #f8f9fa; 
            padding: 20px; 
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 10px; 
            box-shadow: 0 0 20px rgba(0,0,0,0.1); 
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            padding-bottom: 20px; 
            border-bottom: 3px solid #007bff; 
        }
        .header h1 { 
            color: #007bff; 
            margin-bottom: 10px; 
            font-size: 28px; 
        }
        .header p { 
            color: #666; 
            margin-bottom: 5px; 
        }
        .summary { 
            background: #e9ecef; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 25px; 
        }
        .summary-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 15px; 
        }
        .summary-item { 
            text-align: center; 
            padding: 15px; 
            background: white; 
            border-radius: 6px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        }
        .summary-item h3 { 
            color: #007bff; 
            font-size: 18px; 
            margin-bottom: 5px; 
        }
        .summary-item p { 
            font-size: 24px; 
            font-weight: bold; 
            color: #28a745; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px 0; 
            background: white; 
        }
        th { 
            background: #007bff; 
            color: white; 
            padding: 15px; 
            text-align: left; 
            font-weight: bold; 
        }
        td { 
            padding: 12px 15px; 
            border-bottom: 1px solid #ddd; 
        }
        tr:nth-child(even) { 
            background-color: #f8f9fa; 
        }
        tr:hover { 
            background-color: #e3f2fd; 
        }
        .status-active { 
            color: #28a745; 
            font-weight: bold; 
        }
        .status-inactive { 
            color: #dc3545; 
            font-weight: bold; 
        }
        .total-row { 
            background: #17a2b8 !important; 
            color: white; 
            font-weight: bold; 
            font-size: 18px; 
        }
        .footer { 
            text-align: center; 
            margin-top: 30px; 
            padding-top: 20px; 
            border-top: 2px solid #ddd; 
            color: #666; 
            font-size: 14px; 
        }
        .print-btn { 
            display: inline-block; 
            padding: 12px 25px; 
            background: #007bff; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            margin-top: 20px; 
            cursor: pointer; 
            border: none; 
            font-size: 16px; 
        }
        .print-btn:hover { 
            background: #0056b3; 
        }
        @media print {
            .print-btn { display: none; }
            body { padding: 0; background: white; }
            .container { box-shadow: none; padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>' . htmlspecialchars($titulo) . '</h1>
            <p><strong>Fecha de generación:</strong> ' . date('d/m/Y H:i:s') . '</p>
            <p><strong>Empresa:</strong> MultiProductos</p>
        </div>
        
        <div class="summary">
            <div class="summary-grid">
                <div class="summary-item">
                    <h3>Total Productos</h3>
                    <p>' . count($productos) . '</p>
                </div>
                <div class="summary-item">
                    <h3>Stock Total</h3>
                    <p>' . $stockTotal . ' unidades</p>
                </div>
                <div class="summary-item">
                    <h3>Productos Activos</h3>
                    <p>' . count(array_filter($productos, function($p) { return $p['activo']; })) . '</p>
                </div>
            </div>
        </div>
        
        <h2 style="margin-bottom: 20px; color: #333;">Detalle de Inventario</h2>
        
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Descripción</th>
                    <th>Precio (S/)</th>
                    <th>Stock</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>';
        
        foreach ($productos as $producto) {
            $htmlContent .= '
                <tr>
                    <td><strong>' . htmlspecialchars($producto['nombre']) . '</strong></td>
                    <td>' . htmlspecialchars($producto['descripcion'] ?? 'Sin descripción') . '</td>
                    <td>S/ ' . number_format($producto['precio'], 2) . '</td>
                    <td>' . $producto['stock'] . ' unidades</td>
                    <td class="' . ($producto['activo'] ? 'status-active' : 'status-inactive') . '">
                        ' . ($producto['activo'] ? 'ACTIVO' : 'INACTIVO') . '
                    </td>
                </tr>';
        }
        
        $htmlContent .= '
                <tr class="total-row">
                    <td colspan="3"><strong>TOTAL GENERAL</strong></td>
                    <td><strong>' . $stockTotal . ' unidades</strong></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        
        <div class="footer">
            <p>Reporte generado automáticamente por el Sistema MultiProductos</p>
            <p>&copy; ' . date('Y') . ' - Todos los derechos reservados</p>
        </div>
        
        <center>
            <button class="print-btn" onclick="window.print()">
                📄 Imprimir Reporte
            </button>
        </center>
    </div>
    
    <script>
        // Auto-impresión opcional
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>';
        
        return $htmlContent;
    }
    
    public function descargar($id)
    {
        $reporteModel = new Reporte();
        $reporte = $reporteModel->find($id);
        
        if (!$reporte || empty($reporte['archivoUrl'])) {
            return redirect()->to(base_url('reportes'))->with('error', 'Reporte no encontrado');
        }
        
        $filepath = WRITEPATH . $reporte['archivoUrl'];
        
        if (!file_exists($filepath)) {
            return redirect()->to(base_url('reportes'))->with('error', 'El archivo del reporte no existe');
        }
        
        // Forzar descarga del archivo HTML
        return $this->response->download($filepath, null)
            ->setFileName('reporte_inventario_' . $id . '.html');
    }
    
    public function ver($id)
    {
        $reporteModel = new Reporte();
        $reporte = $reporteModel->find($id);
        
        if (!$reporte || empty($reporte['archivoUrl'])) {
            return redirect()->to(base_url('reportes'))->with('error', 'Reporte no encontrado');
        }
        
        $filepath = WRITEPATH . $reporte['archivoUrl'];
        
        if (!file_exists($filepath)) {
            return redirect()->to(base_url('reportes'))->with('error', 'El archivo del reporte no existe');
        }
        
        // Mostrar el contenido HTML directamente
        echo file_get_contents($filepath);
        exit;
    }
    
    public function eliminar($id)
    {
        $reporteModel = new Reporte();
        $reporte = $reporteModel->find($id);
        
        if (!$reporte) {
            return redirect()->to(base_url('reportes'))->with('error', 'Reporte no encontrado');
        }
        
        // Eliminar archivo físico si existe
        if (!empty($reporte['archivoUrl'])) {
            $filepath = WRITEPATH . $reporte['archivoUrl'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }
        
        // Eliminar registro de la base de datos
        $reporteModel->delete($id);
        
        return redirect()->to(base_url('reportes'))->with('success', 'Reporte eliminado correctamente');
    }
}
<?= $header; ?>

<div class="container py-4">
  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h2 fw-bold text-primary">Reportes del Sistema</h1>
      <p class="text-muted mb-0">Genera y gestiona reportes de inventario</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generarReporteModal">
      <i class="bi bi-plus-circle me-2"></i>Generar Reporte
    </button>
  </div>

  <!-- Mostrar mensajes flash -->
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
      <div class="d-flex align-items-center">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div><?= session()->getFlashdata('success') ?></div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
      <div class="d-flex align-items-center">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        <div><?= session()->getFlashdata('error') ?></div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Filtros -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="searchInput" class="form-label">Buscar reportes</label>
          <div class="input-group">
            <span class="input-group-text bg-transparent">
              <i class="bi bi-search"></i>
            </span>
            <input type="text" class="form-control" placeholder="Buscar por título o descripción..." id="searchInput">
          </div>
        </div>
        <div class="col-md-3">
          <label for="tipoFilter" class="form-label">Tipo de reporte</label>
          <select class="form-select" id="tipoFilter">
            <option value="">Todos los tipos</option>
            <option value="inventario">Inventario</option>
            <option value="ventas">Ventas</option>
            <option value="compras">Compras</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="fechaFilter" class="form-label">Ordenar por fecha</label>
          <select class="form-select" id="fechaFilter">
            <option value="newest">Más recientes primero</option>
            <option value="oldest">Más antiguos primero</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabla de Reportes -->
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0" id="reportesTable">
          <thead class="table-light">
            <tr>
              <th scope="col">Título</th>
              <th scope="col">Descripción</th>
              <th scope="col">Tipo</th>
              <th scope="col">Fecha Generación</th>
              <th scope="col">Origen</th>
              <th scope="col" class="text-end">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($reportes) && is_array($reportes)): ?>
              <?php foreach($reportes as $reporte): ?>
                <tr>
                  <td class="fw-semibold"><?= esc($reporte['titulo']) ?></td>
                  <td class="text-muted"><?= esc($reporte['descripcion'] ?? 'Sin descripción') ?></td>
                  <td>
                    <span class="badge bg-<?= $reporte['tipoReporte'] == 'inventario' ? 'primary' : ($reporte['tipoReporte'] == 'ventas' ? 'success' : 'info') ?>">
                      <?= esc(ucfirst($reporte['tipoReporte'])) ?>
                    </span>
                  </td>
                  <td><?= date('d/m/Y H:i', strtotime($reporte['fechaGeneracion'])) ?></td>
                  <td>
                    <span class="badge bg-<?= $reporte['generadoPorSistema'] ? 'secondary' : 'warning' ?>">
                      <?= $reporte['generadoPorSistema'] ? 'Sistema' : 'Usuario' ?>
                    </span>
                  </td>
                  <td class="text-end">
                    <?php if(!empty($reporte['archivoUrl'])): ?>
                    <!-- Botón para ver reporte -->
                    <a href="<?= base_url('reportes/ver/'.$reporte['reporteId']) ?>" 
                      class="btn btn-sm btn-info me-1" target="_blank">
                      <i class="bi bi-eye me-1"></i>Ver
                    </a>
                    <!-- Botón para descargar HTML -->
                    <a href="<?= base_url('reportes/descargar/'.$reporte['reporteId']) ?>" 
                      class="btn btn-sm btn-primary me-1">
                      <i class="bi bi-download me-1"></i>Descargar
                    </a>
                  <?php endif; ?>
                <!-- Botón para eliminar -->
                <a href="<?= base_url('reportes/eliminar/'.$reporte['reporteId']) ?>" 
       class="btn btn-sm btn-danger" 
       onclick="return confirm('¿Estás seguro de eliminar este reporte?')">
       <i class="bi bi-trash">Eliminar</i>
    </a>
</td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center py-4">
                  <i class="bi bi-file-text display-4 text-muted"></i>
                  <p class="mt-3 text-muted">No hay reportes generados aún</p>
                  <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#generarReporteModal">
                    Generar primer reporte
                  </button>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Paginación -->
  <?php if(isset($pager) && !empty($reportes)): ?>
    <div class="d-flex justify-content-between align-items-center mt-4">
      <div class="text-muted">
        Mostrando <?= count($reportes) ?> reportes
      </div>
      <div>
        <?= $pager->links() ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- Modal para generar reporte -->
<div class="modal fade" id="generarReporteModal" tabindex="-1" aria-labelledby="generarReporteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="generarReporteModalLabel">Generar Nuevo Reporte</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('reportes/generar') ?>" method="POST">
        <div class="modal-body">
          <div class="mb-3">
            <label for="titulo" class="form-label">Título del reporte</label>
            <input type="text" class="form-control" id="titulo" name="titulo" required placeholder="Ej: Reporte de Inventario Enero 2024">
          </div>
          <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Descripción opcional del reporte"></textarea>
          </div>
          <div class="mb-3">
            <label for="tipoReporte" class="form-label">Tipo de reporte</label>
            <select class="form-select" id="tipoReporte" name="tipoReporte" required>
              <option value="inventario" selected>Inventario</option>
              <option value="ventas">Ventas</option>
              <option value="compras">Compras</option>
            </select>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="incluirInactivos" name="incluirInactivos">
            <label class="form-check-label" for="incluirInactivos">
              Incluir productos inactivos
            </label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Generar Reporte</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  .table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
  }
  
  .table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.05);
  }
  
  .badge {
    font-size: 0.75em;
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Filtrado de reportes
    const searchInput = document.getElementById('searchInput');
    const tipoFilter = document.getElementById('tipoFilter');
    const fechaFilter = document.getElementById('fechaFilter');
    const tableRows = document.querySelectorAll('#reportesTable tbody tr');
    
    function filterReports() {
      const searchText = searchInput.value.toLowerCase();
      const tipoValue = tipoFilter.value;
      const fechaValue = fechaFilter.value;
      
      tableRows.forEach(row => {
        if (row.cells.length < 5) return; // Saltar fila vacía
        
        const title = row.cells[0].textContent.toLowerCase();
        const description = row.cells[1].textContent.toLowerCase();
        const type = row.cells[2].textContent.toLowerCase();
        
        const matchesSearch = title.includes(searchText) || description.includes(searchText);
        const matchesType = tipoValue === '' || type.includes(tipoValue);
        
        if (matchesSearch && matchesType) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }
    
    searchInput.addEventListener('input', filterReports);
    tipoFilter.addEventListener('change', filterReports);
    fechaFilter.addEventListener('change', filterReports);
  });
</script>

<?= $footer; ?>
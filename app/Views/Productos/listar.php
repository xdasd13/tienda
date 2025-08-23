<?= $header; ?>

<div class="container py-4">
  <!-- Header Mejorado -->
  <div class="d-flex justify-content-between align-items-center mb-5">
    <div>
      <h1 class="h2 fw-bold text-gradient-primary">Catálogo de Productos</h1>
      <p class="text-muted mb-0">Gestiona todos los productos de tu tienda</p>
    </div>
    <a href="<?= base_url("productos/crear"); ?>" class="btn btn-primary btn-lg px-4">
      <i class="bi bi-plus-circle me-2"></i>Nuevo Producto
    </a>
  </div>

  <!-- Filtros y Búsqueda -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-3 align-items-center">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-transparent border-end-0">
              <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" class="form-control border-start-0" placeholder="Buscar productos..." id="searchInput">
          </div>
        </div>
        <div class="col-md-3">
          <select class="form-select" id="statusFilter">
            <option value="">Todos los estados</option>
            <option value="active">Activo</option>
            <option value="inactive">Inactivo</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- Mostrar mensajes flash -->
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
      <div class="d-flex align-items-center">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div><?= session()->getFlashdata('success') ?></div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
      <div class="d-flex align-items-center">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        <div><?= session()->getFlashdata('error') ?></div>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Product Grid -->
  <?php if(!empty($productos) && is_array($productos)): ?>
    <div class="row g-4" id="productGrid">
      <?php foreach($productos as $producto): ?>
        <div class="col-md-6 col-lg-4 col-xl-3 product-item">
          <div class="card product-card h-100 border-0 shadow-sm">
            <!-- Badge de Estado -->
            <div class="position-absolute top-0 end-0 m-2">
              <span class="badge bg-<?= $producto['activo'] ? 'success' : 'secondary' ?>">
                <?= $producto['activo'] ? 'Activo' : 'Inactivo' ?>
              </span>
            </div>
            
            <!-- Imagen del Producto -->
            <div class="product-image-wrapper">
              <?php if(!empty($producto['imagen'])): ?>
                <img src="<?= base_url($producto['imagen']) ?>" 
                     class="card-img-top" alt="<?= esc($producto['nombre']) ?>" 
                     onerror="this.src='data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22286%22%20height%3D%22180%22%20viewBox%3D%220%200%20286%20180%22%3E%3Crect%20fill%3D%22%23f8f9fa%22%20width%3D%22286%22%20height%3D%22180%22%2F%3E%3Ctext%20fill%3D%22%236c757d%22%20font-family%3D%22sans-serif%22%20font-size%3D%2218%22%20dy%3D%2210.5%22%20font-weight%3D%22bold%22%20x%3D%2250%25%22%20y%3D%2250%25%22%20text-anchor%3D%22middle%22%3ESin%20Imagen%3C%2Ftext%3E%3C%2Fsvg%3E'">
              <?php else: ?>
                <div class="d-flex align-items-center justify-content-center bg-light product-placeholder">
                  <span class="text-muted">Sin imagen</span>
                </div>
              <?php endif; ?>
            </div>

            <!-- Información del producto -->
            <div class="card-body">
              <h5 class="card-title text-dark fw-semibold"><?= esc($producto['nombre']) ?></h5>
              <p class="card-text text-muted small mb-2 line-clamp-2"><?= esc($producto['descripcion']) ?></p>
              
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-primary fs-5">S/<?= number_format($producto['precio'], 2) ?></span>
                <span class="badge bg-<?= $producto['stock'] > 0 ? 'success' : 'danger' ?>">
                  Stock: <?= $producto['stock'] ?>
                </span>
              </div>
            </div>

            <!-- Acciones -->
            <div class="card-footer bg-transparent border-0 pt-0">
              <div class="d-grid gap-2">
                <a href="<?= base_url('productos/editar/'.$producto['productoId']) ?>" 
                   class="btn btn-outline-primary btn-sm">
                   <i class="bi bi-pencil me-1"></i> Editar
                </a>
                <a href="<?= base_url('productos/borrar/'.$producto['productoId']) ?>" 
                   class="btn btn-outline-danger btn-sm" 
                   onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')">
                   <i class="bi bi-trash me-1"></i> Eliminar
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <!-- Estado vacío -->
    <div class="text-center py-5">
      <div class="mb-4">
        <i class="bi bi-inbox display-1 text-muted"></i>
      </div>
      <h3 class="h4 text-muted mb-3">No hay productos registrados</h3>
      <p class="text-muted mb-4">Comienza agregando tu primer producto al catálogo</p>
      <a href="<?= base_url("productos/crear"); ?>" class="btn btn-primary px-4">
        <i class="bi bi-plus-circle me-2"></i>Crear primer producto
      </a>
    </div>
  <?php endif; ?>

  <!-- Paginación (si es necesaria) -->
  <?php if(isset($pager) && !empty($productos)): ?>
    <div class="d-flex justify-content-center mt-5">
      <?= $pager->links() ?>
    </div>
  <?php endif; ?>
</div>

<style>
  :root {
    --primary: #0d6efd;
    --primary-dark: #0a58ca;
    --success: #198754;
    --danger: #dc3545;
    --secondary: #6c757d;
    --light: #f8f9fa;
    --dark: #212529;
  }
  
  .text-gradient-primary {
    background: linear-gradient(135deg, var(--primary), #0dcaf0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  
  .product-card {
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
  }
  
  .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
  }
  
  .product-image-wrapper {
    height: 200px;
    overflow: hidden;
    position: relative;
  }
  
  .product-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }
  
  .product-card:hover .product-image-wrapper img {
    transform: scale(1.05);
  }
  
  .product-placeholder {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
  }
  
  .line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  
  .btn {
    border-radius: 8px;
    transition: all 0.2s ease;
  }
  
  .btn:hover {
    transform: translateY(-1px);
  }
  
  .alert {
    border-radius: 12px;
  }
  
  .input-group-text {
    border-radius: 8px 0 0 8px;
  }
  
  .form-control, .form-select {
    border-radius: 8px;
  }
  
  .card {
    border-radius: 12px;
  }
  
  /* Animaciones para filtros */
  .product-item {
    transition: all 0.3s ease;
  }
</style>

<script>
  // Funcionalidad básica de filtrado
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const statusFilter = document.getElementById('statusFilter');
    const productItems = document.querySelectorAll('.product-item');
    
    function filterProducts() {
      const searchText = searchInput.value.toLowerCase();
      const categoryValue = categoryFilter.value;
      const statusValue = statusFilter.value;
      
      productItems.forEach(item => {
        const productName = item.querySelector('.card-title').textContent.toLowerCase();
        const productDescription = item.querySelector('.card-text').textContent.toLowerCase();
        const productStatus = item.querySelector('.badge').textContent.toLowerCase();
        
        const matchesSearch = productName.includes(searchText) || productDescription.includes(searchText);
        const matchesCategory = categoryValue === '' || true; // Implementar lógica de categoría si está disponible
        const matchesStatus = statusValue === '' || 
                             (statusValue === 'active' && productStatus.includes('activo')) ||
                             (statusValue === 'inactive' && productStatus.includes('inactivo'));
        
        if (matchesSearch && matchesCategory && matchesStatus) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    }
    
    searchInput.addEventListener('input', filterProducts);
    categoryFilter.addEventListener('change', filterProducts);
    statusFilter.addEventListener('change', filterProducts);
  });
</script>

<?= $footer; ?>
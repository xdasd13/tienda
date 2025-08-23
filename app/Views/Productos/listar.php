<?= $header; ?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary fw-bold">📦 Catálogo de Productos</h2>
    <a href="<?= base_url("productos/crear"); ?>" class="btn btn-primary">
      + Registrar Producto
    </a>
  </div>

  <!-- Mostrar mensajes flash -->
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= session()->getFlashdata('success') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= session()->getFlashdata('error') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if(!empty($productos) && is_array($productos)): ?>
    <div class="row g-4">
      <?php foreach($productos as $producto): ?>
        <div class="col-md-4 col-lg-3">
          <div class="card shadow-sm border-0 h-100">
            <!-- Imagen -->
            <?php if(!empty($producto['imagen'])): ?>
              <img src="<?= base_url($producto['imagen']) ?>" 
                   class="card-img-top" alt="<?= esc($producto['nombre']) ?>" 
                   style="height: 200px; object-fit: cover;"
                   onerror="this.src='<?= base_url('assets/img/placeholder.jpg') ?>'">
            <?php else: ?>
              <div class="d-flex align-items-center justify-content-center bg-light" 
                   style="height: 200px;">
                <span class="text-muted">Sin imagen</span>
              </div>
            <?php endif; ?>

            <!-- Información del producto -->
            <div class="card-body text-center">
              <h5 class="card-title text-primary"><?= esc($producto['nombre']) ?></h5>
              <p class="card-text text-muted small"><?= esc($producto['descripcion']) ?></p>
              <p class="fw-bold text-success mb-1">$<?= number_format($producto['precio'], 2) ?></p>
              <span class="badge bg-<?= $producto['stock'] > 0 ? 'success' : 'danger' ?>">
                Stock: <?= $producto['stock'] ?>
              </span>
              <br>
              <span class="badge bg-<?= $producto['activo'] ? 'primary' : 'secondary' ?> mt-1">
                <?= $producto['activo'] ? 'Activo' : 'Inactivo' ?>
              </span>
            </div>

            <!-- Acciones -->
            <div class="card-footer bg-white border-0 text-center">
              <a href="<?= base_url('productos/editar/'.$producto['productoId']) ?>" 
                 class="btn btn-sm btn-outline-primary me-2">✏️ Editar</a>
              <a href="<?= base_url('productos/borrar/'.$producto['productoId']) ?>" 
                 class="btn btn-sm btn-outline-danger" 
                 onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                 🗑️ Eliminar
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">
      No hay productos registrados.
    </div>
  <?php endif; ?>
</div>

<?= $footer; ?>
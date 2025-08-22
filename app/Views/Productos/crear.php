<?= $header; ?>

<div class="container mt-2">
  <div class="my-2 d-flex justify-content-between align-items-center">
    <h4>Registro de Productos</h4>
    <a href="<?= base_url("productos"); ?>" class="btn btn-outline-primary btn-sm">Volver</a>
  </div>

  <form method="POST" action="<?= base_url('productos/guardar') ?>" enctype="multipart/form-data">
    <div class="card shadow-sm">
      <div class="card-body row g-3">
        
        <div class="col-md-6">
          <label for="nombre" class="form-label">Nombre del producto</label>
          <input type="text" class="form-control" name="nombre" id="nombre" required autofocus>
        </div>

        <div class="col-md-6">
          <label for="precio" class="form-label">Precio</label>
          <input type="number" class="form-control" step="0.01" min="0" name="precio" id="precio" required>
        </div>

        <div class="col-md-4">
          <label for="stock" class="form-label">Stock</label>
          <input type="number" class="form-control" name="stock" id="stock" min="0" required>
        </div>

        <div class="mb-3">
          <label for="categoriaId" class="form-label">Categoría</label>
          <select name="categoriaId" id="categoriaId" class="form-select">
            <option value="">Seleccione una categoría</option>
            <?php foreach($categorias as $cat): ?>
            <option value="<?= $cat['categoriaId'] ?>"><?= $cat['nombre'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="marcaId" class="form-label">Marca</label>
          <select name="marcaId" id="marcaId" class="form-select">
            <option value="">Seleccione una marca</option>
            <?php foreach($marcas as $marca): ?>
              <option value="<?= $marca['marcaId'] ?>"><?= $marca['nombre'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-12">
          <label for="descripcion" class="form-label">Descripción</label>
          <textarea class="form-control" name="descripcion" id="descripcion" rows="3"></textarea>
        </div>

        <div class="col-md-6">
          <label for="imagen" class="form-label">Imagen del producto</label>
          <input type="file" class="form-control" name="imagen" id="imagen" accept="image/png,image/jpeg,image/jpg">
        </div>

        <div class="col-md-6">
          <label for="activo" class="form-label">Estado</label>
          <select class="form-select" name="activo" id="activo">
            <option value="1" selected>Activo</option>
            <option value="0">Inactivo</option>
          </select>
        </div>
      </div>

      <div class="card-footer text-end">
        <button type="reset" class="btn btn-sm btn-outline-secondary">Cancelar</button>
        <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
      </div>
    </div>
  </form>
</div>

<?= $footer; ?>

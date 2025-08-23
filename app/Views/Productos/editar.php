<?= $header; ?>

<div class="container mt-2">
  <div class="my-2">
    <h4>Edición de Producto</h4>
    <a href="<?= base_url("productos"); ?>">Volver</a>
  </div>

  <form method="POST" action="<?= base_url('productos/actualizar') ?>" enctype="multipart/form-data">
  
    <!-- PK oculta -->
    <input type="hidden" name="productoId" value="<?= $producto['productoId'] ?>">

    <div class="card">
      <div class="card-body">
        <div class="mb-3">
          <label for="nombre">Nombre del producto</label>
          <input type="text" class="form-control" name="nombre" id="nombre" 
                 value="<?= $producto['nombre'] ?>" autofocus required>
        </div>

        <div class="mb-3">
          <label for="descripcion">Descripción</label>
          <textarea class="form-control" name="descripcion" id="descripcion" rows="3" required><?= $producto['descripcion'] ?></textarea>
        </div>

        <div class="mb-3">
          <label for="precio">Precio</label>
          <input type="number" step="0.01" class="form-control" name="precio" id="precio" 
                 value="<?= $producto['precio'] ?>" required>
        </div>

        <div class="mb-3">
          <label for="stock">Stock</label>
          <input type="number" class="form-control" name="stock" id="stock" 
                 value="<?= $producto['stock'] ?>" required>
        </div>

        <div class="mb-3">
          <label for="categoriaId" class="form-label">Categoría</label>
          <select name="categoriaId" id="categoriaId" class="form-select" required>
            <option value="">Seleccione una categoría</option>
            <?php foreach($categorias as $cat): ?>
            <option value="<?= $cat['categoriaId'] ?>" <?= ($cat['categoriaId'] == $producto['categoriaId']) ? 'selected' : '' ?>>
                <?= $cat['nombre'] ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="marcaId" class="form-label">Marca</label>
          <select name="marcaId" id="marcaId" class="form-select" required>
            <option value="">Seleccione una marca</option>
            <?php foreach($marcas as $marca): ?>
              <option value="<?= $marca['marcaId'] ?>" <?= ($marca['marcaId'] == $producto['marcaId']) ? 'selected' : '' ?>>
                <?= $marca['nombre'] ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="my-3">
          <!-- Vista previa de la imagen actual -->
          <label for="">Imagen actual</label><br>
          <?php if(!empty($producto['imagen'])): ?>
            <img src="<?= base_url($producto['imagen']) ?>" 
                 alt="Imagen del producto" class="img-fluid" style="max-width: 300px">
            <div class="form-check mt-2">
              <input class="form-check-input" type="checkbox" name="eliminar_imagen" id="eliminar_imagen" value="1">
              <label class="form-check-label" for="eliminar_imagen">
                Eliminar imagen actual
              </label>
            </div>
          <?php else: ?>
            <span class="text-muted">Sin imagen</span>
          <?php endif; ?>
        </div>

        <div class="mb-3">
          <label for="imagen">Actualizar imagen del producto</label>
          <input type="file" class="form-control" name="imagen" id="imagen" 
                 accept="image/png,image/jpeg,image/jpg">
          <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB</small>
        </div>

        <div class="mb-3">
          <label for="activo" class="form-label">Estado</label>
          <select class="form-select" name="activo" id="activo">
            <option value="1" <?= ($producto['activo'] == 1) ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= ($producto['activo'] == 0) ? 'selected' : '' ?>>Inactivo</option>
          </select>
        </div>
      </div>

      <div class="card-footer text-end">
        <a href="<?= base_url('productos') ?>" class="btn btn-sm btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
      </div>
    </div>
  </form>
</div>

<?= $footer; ?>
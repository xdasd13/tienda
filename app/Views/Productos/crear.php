<?= $header; ?>

<div class="container mt-2">
  <div class="my-2 d-flex justify-content-between align-items-center">
    <h4>Registro de Productos</h4>
    <a href="<?= base_url("productos"); ?>" class="btn btn-outline-primary btn-sm">Volver</a>
  </div>

  <!-- Mostrar errores de validación -->
  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <h6 class="alert-heading">❌ Errores de validación:</h6>
      <ul class="mb-0">
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
          <li><?= esc($error) ?></li>
        <?php endforeach; ?>
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <form method="POST" action="<?= base_url('productos/guardar') ?>" enctype="multipart/form-data">
    <div class="card shadow-sm">
      <div class="card-body row g-3">
        
        <div class="col-md-6">
          <label for="nombre" class="form-label">Nombre del producto *</label>
          <input type="text" class="form-control" name="nombre" id="nombre" 
                 value="<?= old('nombre') ?>" required autofocus>
          <div class="form-text">Mínimo 3 caracteres</div>
        </div>

        <div class="col-md-6">
          <label for="precio" class="form-label">Precio *</label>
          <input type="number" class="form-control" step="0.01" min="0" 
                 name="precio" id="precio" value="<?= old('precio') ?>" required>
          <div class="form-text">Ej: 19.99</div>
        </div>

        <div class="col-md-4">
          <label for="stock" class="form-label">Stock *</label>
          <input type="number" class="form-control" name="stock" id="stock" 
                 min="0" value="<?= old('stock') ?>" required>
          <div class="form-text">Cantidad disponible</div>
        </div>

        <div class="col-md-4">
          <label for="categoriaId" class="form-label">Categoría *</label>
          <select name="categoriaId" id="categoriaId" class="form-select" required>
            <option value="">Seleccione una categoría</option>
            <?php foreach($categorias as $cat): ?>
            <option value="<?= $cat['categoriaId'] ?>" 
                    <?= (old('categoriaId') == $cat['categoriaId']) ? 'selected' : '' ?>>
                <?= esc($cat['nombre']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label for="marcaId" class="form-label">Marca *</label>
          <select name="marcaId" id="marcaId" class="form-select" required>
            <option value="">Seleccione una marca</option>
            <?php foreach($marcas as $marca): ?>
              <option value="<?= $marca['marcaId'] ?>" 
                      <?= (old('marcaId') == $marca['marcaId']) ? 'selected' : '' ?>>
                  <?= esc($marca['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12">
          <label for="descripcion" class="form-label">Descripción</label>
          <textarea class="form-control" name="descripcion" id="descripcion" 
                    rows="3"><?= old('descripcion') ?></textarea>
          <div class="form-text">Descripción detallada del producto</div>
        </div>

        <div class="col-md-6">
          <label for="imagen" class="form-label">Imagen del producto *</label>
          <input type="file" class="form-control" name="imagen" id="imagen" 
                 accept="image/png,image/jpeg,image/jpg" required>
          <div class="form-text">Formatos: JPG, JPEG, PNG. Máx: 2MB</div>
          <div id="preview-container" class="mt-2" style="display: none;">
            <img id="preview-image" src="#" alt="Vista previa" 
                 style="max-width: 200px; max-height: 200px; border-radius: 4px;">
          </div>
        </div>

        <div class="col-md-6">
          <label for="activo" class="form-label">Estado</label>
          <select class="form-select" name="activo" id="activo">
            <option value="1" <?= (old('activo', '1') == '1') ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= (old('activo') == '0') ? 'selected' : '' ?>>Inactivo</option>
          </select>
          <div class="form-text">Estado del producto en el catálogo</div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button type="reset" class="btn btn-sm btn-outline-secondary">Cancelar</button>
        <button type="submit" class="btn btn-sm btn-primary">Guardar Producto</button>
      </div>
    </div>
  </form>
</div>

<script>
// Vista previa de la imagen
document.getElementById('imagen').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('preview-container');
    const previewImage = document.getElementById('preview-image');
    const file = e.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        previewContainer.style.display = 'none';
    }
});
</script>

<?= $footer; ?>
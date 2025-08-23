<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;

class ProductoController extends BaseController
{
    public function index(): string
    {
        $producto = new Producto();

        $datos['productos'] = $producto->orderBy('productoId', 'ASC')->findAll();
        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        return view('productos/listar', $datos);
    }

    public function crear(): string
    {
        $categoria = new Categoria();
        $marca = new Marca();

        $datos['categorias'] = $categoria->findAll();
        $datos['marcas'] = $marca->findAll();

        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        return view('productos/crear', $datos);
    }

    public function guardar()
    {
        $producto = new Producto();
        $validation = \Config\Services::validation();

        // Validaciones
        $rules = [
            'nombre' => 'required|min_length[3]|max_length[150]',
            'precio' => 'required|decimal',
            'stock' => 'required|integer',
            'imagen' => 'uploaded[imagen]|max_size[imagen,2048]|is_image[imagen]|mime_in[imagen,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Procesar la imagen
        $imagen = $this->request->getFile('imagen');
        $nombreImagen = '';

        if ($imagen->isValid() && !$imagen->hasMoved()) {
            $nuevoNombre = $imagen->getRandomName();
            $imagen->move(ROOTPATH . 'public/uploads/productos', $nuevoNombre);
            $nombreImagen = 'uploads/productos/' . $nuevoNombre;
        }

        $registro = [
            'nombre'       => $this->request->getVar('nombre'),
            'descripcion'  => $this->request->getVar('descripcion'),
            'precio'       => $this->request->getVar('precio'),
            'stock'        => $this->request->getVar('stock'),
            'categoriaId'  => $this->request->getVar('categoriaId'),
            'marcaId'      => $this->request->getVar('marcaId'),
            'imagen'       => $nombreImagen,
            'activo'       => $this->request->getVar('activo') ?? true
        ];

        $producto->insert($registro);

        // CORRECCIÓN: Usar session() en lugar de ->with()
        session()->setFlashdata('success', 'Producto agregado correctamente');
        return redirect()->to(base_url('productos'));
    }

    public function editar($id = null)
    {
        $producto = new Producto();
        $categoria = new Categoria();
        $marca = new Marca();

        $result = $producto->where('productoId', $id)->first();

        if (!$result) {
            session()->setFlashdata('error', 'Producto no encontrado');
            return redirect()->to(base_url('productos'));
        } else {
            $datos['producto'] = $result;
            $datos['categorias'] = $categoria->findAll();
            $datos['marcas'] = $marca->findAll();

            $datos['header'] = view('Layouts/header');
            $datos['footer'] = view('Layouts/footer');

            return view('productos/editar', $datos);
        }
    }

    public function actualizar()
    {
        $producto = new Producto();
        $id = $this->request->getVar('productoId');

        // Obtener producto actual
        $productoActual = $producto->find($id);
        if (!$productoActual) {
            session()->setFlashdata('error', 'Producto no encontrado');
            return redirect()->to(base_url('productos'));
        }

        // Reglas de validación (la imagen no es obligatoria en actualizar)
        $rules = [
            'nombre' => 'required|min_length[3]|max_length[150]',
            'precio' => 'required|decimal',
            'stock' => 'required|integer',
            'imagen' => 'max_size[imagen,2048]|is_image[imagen]|mime_in[imagen,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Procesar la nueva imagen si se subió
        $imagen = $this->request->getFile('imagen');
        $nombreImagen = $productoActual['imagen']; // Mantener la imagen actual por defecto

        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            // Eliminar imagen anterior si existe
            if ($productoActual['imagen'] && file_exists(ROOTPATH . 'public/' . $productoActual['imagen'])) {
                unlink(ROOTPATH . 'public/' . $productoActual['imagen']);
            }

            $nuevoNombre = $imagen->getRandomName();
            $imagen->move(ROOTPATH . 'public/uploads/productos', $nuevoNombre);
            $nombreImagen = 'uploads/productos/' . $nuevoNombre;
        }

        // Verificar si se quiere eliminar la imagen actual
        $eliminarImagen = $this->request->getVar('eliminar_imagen');
        if ($eliminarImagen && $nombreImagen) {
            if (file_exists(ROOTPATH . 'public/' . $nombreImagen)) {
                unlink(ROOTPATH . 'public/' . $nombreImagen);
            }
            $nombreImagen = '';
        }

        $datos = [
            'nombre'       => $this->request->getVar('nombre'),
            'descripcion'  => $this->request->getVar('descripcion'),
            'precio'       => $this->request->getVar('precio'),
            'stock'        => $this->request->getVar('stock'),
            'categoriaId'  => $this->request->getVar('categoriaId'),
            'marcaId'      => $this->request->getVar('marcaId'),
            'imagen'       => $nombreImagen,
            'activo'       => $this->request->getVar('activo') ?? true
        ];

        $producto->update($id, $datos);

        // CORRECCIÓN: Usar session() en lugar de ->with()
        session()->setFlashdata('success', 'Producto actualizado correctamente');
        return redirect()->to(base_url('productos'));
    }

    public function borrar($id = null)
    {
        $producto = new Producto();
        
        // Obtener producto para eliminar su imagen
        $productoEliminar = $producto->find($id);
        if (!$productoEliminar) {
            session()->setFlashdata('error', 'Producto no encontrado');
            return redirect()->to(base_url('productos'));
        }
        
        // Eliminar imagen del servidor si existe
        if ($productoEliminar['imagen'] && file_exists(ROOTPATH . 'public/' . $productoEliminar['imagen'])) {
            unlink(ROOTPATH . 'public/' . $productoEliminar['imagen']);
        }
        
        $producto->where('productoId', $id)->delete($id);

        // CORRECCIÓN: Usar session() en lugar de ->with()
        session()->setFlashdata('success', 'Producto eliminado correctamente');
        return redirect()->to(base_url('productos'));
    }
}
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

        $registro = [
            'nombre'       => $this->request->getVar('nombre'),
            'descripcion'  => $this->request->getVar('descripcion'),
            'precio'       => $this->request->getVar('precio'),
            'stock'        => $this->request->getVar('stock'),
            'categoriaId'  => $this->request->getVar('categoriaId'),
            'marcaId'      => $this->request->getVar('marcaId'),
            'activo'       => $this->request->getVar('activo') ?? true
        ];

        $producto->insert($registro);

        return $this->response->redirect(base_url('productos'));
    }

    public function editar($id = null)
    {
        $producto = new Producto();
        $categoria = new Categoria();
        $marca = new Marca();

        $result = $producto->where('productoId', $id)->first();

        if (!$result) {
            return $this->response->redirect(base_url('productos'));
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

        $datos = [
            'nombre'       => $this->request->getVar('nombre'),
            'descripcion'  => $this->request->getVar('descripcion'),
            'precio'       => $this->request->getVar('precio'),
            'stock'        => $this->request->getVar('stock'),
            'categoriaId'  => $this->request->getVar('categoriaId'),
            'marcaId'      => $this->request->getVar('marcaId'),
            'activo'       => $this->request->getVar('activo')
        ];

        $producto->update($id, $datos);

        return $this->response->redirect(base_url('productos'));
    }

    public function borrar($id = null)
    {
        $producto = new Producto();
        $producto->where('productoId', $id)->delete($id);

        return $this->response->redirect(base_url('productos'));
    }
}

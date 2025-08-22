# 🛒 Catálogo de Tienda Virtual

Este proyecto es una aplicación web desarrollada en **PHP**, **MySQL** y **Bootstrap 5**, que permite gestionar un catálogo de productos para una tienda virtual.  
El sistema incluye manejo de productos, categorías, marcas, imágenes, control de stock y generación de reportes.

---

## 🚀 Características principales

- 📦 **Gestión de productos**: agregar, editar y eliminar productos.
- 🏷️ **Categorías y marcas**: organización de productos por categorías y marcas.
- 🖼️ **Imágenes de productos**: cada producto puede tener una imagen asociada.
- 📊 **Reportes de stock**: consulta del stock disponible por producto.
- ✅ **Activación/Inactivación**: los productos pueden estar activos o inactivos en el catálogo.
- ⏱️ **Registro automático de fecha de creación** de cada producto.
- 🎨 **Interfaz responsiva** con Bootstrap 5.

---

## 🗂️ Estructura de la Base de Datos

La base de datos cuenta con las siguientes tablas principales:

- **productos**
- **categorias**
- **marcas**

### Tabla `productos`
```sql
CREATE TABLE productos (
    productoId INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    categoriaId INT,
    marcaId INT,
    imagen VARCHAR(255),
    activo BOOLEAN DEFAULT TRUE,
    fechaCreacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoriaId) REFERENCES categorias(categoriaId) 
        ON UPDATE CASCADE 
        ON DELETE SET NULL,
    FOREIGN KEY (marcaId) REFERENCES marcas(marcaId) 
        ON UPDATE CASCADE 
        ON DELETE SET NULL
) ENGINE=InnoDB;

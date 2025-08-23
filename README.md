# 🛒 Proyecto: Catálogo de Productos con CodeIgniter

Este proyecto es una aplicación web desarrollada con **CodeIgniter 4** que permite gestionar un catálogo de productos.  
Las funcionalidades principales incluyen:

- 📦 **Registrar productos** en la base de datos.
- ✏️ **Editar productos existentes**.
- 🗑️ **Eliminar productos** de forma segura.
- 📑 **Generar reportes** que se muestran en una página básica en HTML.
- ⬇️ **Descargar reportes** en formato descargable.
- 🌐 Acceso al sistema a través de la URL personalizada: `multiproductos.test`.

---

## 🚀 Tecnologías utilizadas

- **CodeIgniter 4** (Framework PHP)
- **PHP 8+**
- **MySQL / MariaDB**
- **Laragon** (entorno de desarrollo local)
- **Bootstrap 5** (para estilos y diseño básico)
- **HTML5 y CSS3**

---

## ⚙️ Requisitos previos

Antes de comenzar asegúrate de tener instalado:

- [Laragon](https://laragon.org/) o un servidor local similar (XAMPP/WAMP).
- PHP 8.0 o superior.
- Composer (para gestión de dependencias).
- MySQL / MariaDB.

---

## 📂 Configuración del proyecto

### 1. Clonar o descargar el proyecto
Coloca la carpeta del proyecto dentro de la ruta de Laragon:
** C:\laragon\www\ **

---

### 2. Configurar el host virtual en Laragon
1. Abre **Laragon**.  
2. Ve a: **Menú → Apache → Virtual Hosts**.  
3. Agrega la entrada:
4. Reinicia Laragon.  
5. Ahora podrás acceder al proyecto desde tu navegador en: http://multiproductos.test

---

### 3. Crear la base de datos
1. Abre **phpMyAdmin** o el cliente MySQL que prefieras.  
2. Crea una nueva base de datos con el nombre:
```sql
CREATE DATABASE tiendaCatalogo;
```

---
### 4. Configurar conexión a la base de datos en CodeIgniter

Edita el archivo:
```
app/Config/Database.php
```
Y ajusta la configuración a tu entorno local:
```
public $default = [
    'DSN'      => '',
    'hostname' => '127.0.0.1',
    'username' => 'root',
    'password' => '',
    'database' => 'tiendaCatalogo',
    'DBDriver' => 'MySQLi',
    'DBPrefix' => '',
    'pConnect' => false,
    'DBDebug'  => true,
    'charset'  => 'utf8',
    'DBCollat' => 'utf8_general_ci',
    'swapPre'  => '',
    'encrypt'  => false,
    'compress' => false,
    'strictOn' => false,
    'failover' => [],
    'port'     => 3306,
];

```

---
### 6. Ejecutar el proyecto

Inicia Laragon.

Abre el navegador y escribe:

http://multiproductos.test


Te llevará automáticamente a la página de inicio del sistema. 🎉

---

### 📑 Funcionalidades principales
🔹 Gestión de productos

- Registrar un nuevo producto con todos sus datos.

- Editar productos ya registrados.

- Eliminar productos sin errores.

- Listar productos en un catálogo.

🔹 Reportes

- Generación de reportes en una página HTML básica.

- Opción de descargar reportes para guardarlos localmente.

---

### 📸 Vista previa del flujo

1. Inicio → Página principal accesible desde multiproductos.test.

2. Catálogo → Listado de todos los productos.

3. Registrar producto → Formulario para agregar nuevos productos.

4. Editar producto → Modificación de registros existentes.

5. Eliminar producto → Borrado de productos del catálogo.

6. Reportes → Generar y descargar reportes.





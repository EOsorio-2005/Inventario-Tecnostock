# TecnoStock - Sistema de Control de Inventario (MVP)

## 1. Análisis y Alcance
* **Problema:** Necesidad de controlar existencias, entradas y salidas de productos tecnológicos evitando quiebres de stock o registros inconsistentes.
* **Alcance:** MVP web en arquitectura cliente-servidor (HTML5/Bootstrap 5, JavaScript, PHP 8 con PDO y MySQL).
* **Actor principal:** Encargado de Inventario / Administrador (autenticado mediante sesión).

## 2. Requerimientos Funcionales y Reglas de Negocio
1. **Autenticación:** Acceso restringido solo a usuarios activos (`estado = 1`).
2. **Gestión de Productos (CRUD):** Registro con código único (`UNIQUE`), edición, listado, búsqueda por código/nombre/categoría y desactivación lógica (`estado = 0`, sin borrado físico).
3. **Control de Movimientos:** Registro de `Entrada` y `Salida` con actualización atómica del stock mediante transacciones PDO (`beginTransaction` / `commit` / `rollBack`).
4. **Integridad y Alertas:** Prohibición de precios o stocks negativos, bloqueo de salidas mayores al stock disponible y alerta visual en rojo cuando `stock_actual < stock_minimo`.

## 3. Instalación Rápida
1. Copiar la carpeta en `C:\xampp\htdocs\tecnostock`.
2. Importar el archivo `bdd_tecnostock.sql` en phpMyAdmin (`http://localhost/phpmyadmin`).
3. Ingresar a `http://localhost/tecnostock/login.php` con `admin@tecnostock.cl` / `123456`.

## 4. Matriz de Pruebas Verificadas
| Caso de Prueba | Tipo | Entrada / Acción | Resultado Esperado | Estado |
| :--- | :--- | :--- | :--- | :---: |
| Inicio de sesión válido | Normal | `admin@tecnostock.cl` / `123456` | Redirección a `productos.php` | Aprobado |
| Código duplicado | Error | Registrar producto con código existente | Alerta de código duplicado y bloqueo de inserción | Aprobado |
| Valores negativos | Límite | Ingresar precio o cantidad `< 0` | Bloqueo en cliente (JS/HTML5) y servidor (`CHECK`) | Aprobado |
| Salida excesiva | Límite | Retirar cantidad `> stock_actual` | `rollBack()` de transacción y alerta de stock insuficiente | Aprobado |
| Desactivación lógica | Normal | Clic en "Desactivar" en producto | Oculto en catálogo; registro conservado con `estado = 0` | Aprobado |
| Alerta bajo stock | Normal | Dejar `stock_actual < stock_minimo` | Fila resaltada en rojo (`table-danger`) con etiqueta | Aprobado |
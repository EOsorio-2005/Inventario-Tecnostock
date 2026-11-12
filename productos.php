<?php
require 'conexion.php'; // 1. Conexión a la base de datos
include 'header.php';   // 2. Traemos el menú y la validación de sesión

// 3. Lógica para la barra de búsqueda
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// 4. Consulta SQL base: une Producto con Categoría y filtra solo los activos (estado = 1)
$sql = "SELECT p.*, c.nombre AS categoria_nombre 
        FROM Producto p 
        LEFT JOIN Categoria c ON p.id_categoria = c.id_categoria 
        WHERE p.estado = 1";

// 5. Si el usuario escribió algo en el buscador, agregamos filtros a la consulta
if ($busqueda != '') {
    $sql .= " AND (p.nombre LIKE :busqueda OR p.codigo LIKE :busqueda OR c.nombre LIKE :busqueda)";
}

$stmt = $conexion->prepare($sql);

if ($busqueda != '') {
    $busquedaParam = "%$busqueda%";
    $stmt->bindParam(':busqueda', $busquedaParam);
}

$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Encabezado de la página -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Catálogo de Productos</h2>
    <a href="form_producto.php" class="btn btn-success">Nuevo Producto</a>
</div>

<!-- Formulario de búsqueda -->
<form method="GET" action="productos.php" class="mb-4">
    <div class="input-group">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar por código, nombre o categoría..." value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit" class="btn btn-primary">Buscar</button>
        <?php if($busqueda != ''): ?>
            <a href="productos.php" class="btn btn-secondary">Limpiar</a>
        <?php endif; ?>
    </div>
</form>

<!-- Tabla de productos -->
<div class="table-responsive shadow-sm">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock Actual</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($productos) > 0): ?>
                <?php foreach ($productos as $p): ?>
                    <?php 
                    // 6. REGLA DE NEGOCIO: Alerta visual de bajo stock
                    $stockBajo = ($p['stock_actual'] < $p['stock_minimo']);
                    $clase_alerta = $stockBajo ? 'table-danger' : ''; 
                    ?>
                    <tr class="<?php echo $clase_alerta; ?>">
                        <td><?php echo htmlspecialchars($p['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($p['categoria_nombre']); ?></td>
                        <td>$<?php echo number_format($p['precio'], 0, ',', '.'); ?></td>
                        <td>
                            <?php echo $p['stock_actual']; ?>
                            <?php if($stockBajo): ?>
                                <span class="badge bg-danger ms-1">Bajo Stock</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Botones de acción que crearemos en los siguientes pasos -->
                            <a href="form_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn btn-warning btn-sm">Editar</a>
                            <a href="desactivar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas desactivar este producto?');">Desactivar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No se encontraron productos activos.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
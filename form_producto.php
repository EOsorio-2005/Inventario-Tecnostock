<?php
require 'conexion.php';
include 'header.php';

// Variables por defecto (para cuando es un producto nuevo)
$id_producto = '';
$codigo = '';
$nombre = '';
$descripcion = '';
$precio = '';
$stock_actual = '';
$stock_minimo = '';
$id_categoria = '';
$titulo = 'Nuevo Producto';

// Si viene un ID por la URL, significa que vamos a EDITAR
if (isset($_GET['id'])) {
    $titulo = 'Editar Producto';
    $id_producto = $_GET['id'];
    
    $stmt = $conexion->prepare("SELECT * FROM Producto WHERE id_producto = :id");
    $stmt->bindParam(':id', $id_producto);
    $stmt->execute();
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($producto) {
        $codigo = $producto['codigo'];
        $nombre = $producto['nombre'];
        $descripcion = $producto['descripcion'];
        $precio = $producto['precio'];
        $stock_actual = $producto['stock_actual'];
        $stock_minimo = $producto['stock_minimo'];
        $id_categoria = $producto['id_categoria'];
    }
}

// Obtener las categorías activas para el menú desplegable
$stmtCat = $conexion->query("SELECT id_categoria, nombre FROM Categoria WHERE estado = 1");
$categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><?php echo $titulo; ?></h4>
            </div>
            <div class="card-body">
                <!-- El formulario enviará los datos a guardar_producto.php -->
                <form method="POST" action="guardar_producto.php">
                    <!-- Campo oculto para saber si estamos editando -->
                    <input type="hidden" name="id_producto" value="<?php echo $id_producto; ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Código del Producto</label>
                            <input type="text" name="codigo" class="form-control" value="<?php echo htmlspecialchars($codigo); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Categoría</label>
                            <select name="id_categoria" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <?php foreach($categorias as $cat): ?>
                                    <option value="<?php echo $cat['id_categoria']; ?>" <?php echo ($id_categoria == $cat['id_categoria']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($nombre); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"><?php echo htmlspecialchars($descripcion); ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Precio</label>
                            <!-- REGLA DE NEGOCIO: min="0" evita valores negativos en la interfaz -->
                            <input type="number" name="precio" class="form-control" value="<?php echo $precio; ?>" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock Actual</label>
                            <input type="number" name="stock_actual" class="form-control" value="<?php echo $stock_actual; ?>" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock Mínimo</label>
                            <input type="number" name="stock_minimo" class="form-control" value="<?php echo $stock_minimo; ?>" min="0" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="productos.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const precio = parseFloat(document.querySelector('input[name="precio"]').value);
    const stockActual = parseInt(document.querySelector('input[name="stock_actual"]').value);
    const stockMinimo = parseInt(document.querySelector('input[name="stock_minimo"]').value);

    if (precio < 0 || stockActual < 0 || stockMinimo < 0) {
        e.preventDefault();
        alert('Validación JS: El precio y los valores de stock no pueden ser negativos.');
    }
});
</script>

<?php include 'footer.php'; ?>
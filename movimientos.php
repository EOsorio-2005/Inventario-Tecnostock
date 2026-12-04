<?php
require 'conexion.php';
include 'header.php';

// 1. Obtener productos activos para llenar la lista desplegable
$stmtProd = $conexion->query("SELECT id_producto, nombre, stock_actual FROM Producto WHERE estado = 1");
$productos = $stmtProd->fetchAll(PDO::FETCH_ASSOC);

// 2. Obtener el historial de movimientos para mostrarlo en la tabla
$sqlHistorial = "SELECT m.fecha_hora, m.tipo, m.cantidad, m.observacion, p.nombre AS producto, u.nombre AS usuario 
                 FROM Movimiento m
                 INNER JOIN Producto p ON m.id_producto = p.id_producto
                 INNER JOIN Usuario u ON m.id_usuario = u.id_usuario
                 ORDER BY m.fecha_hora DESC LIMIT 20";
$stmtHist = $conexion->query($sqlHistorial);
$movimientos = $stmtHist->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row">
    <!-- Panel Izquierdo: Formulario de Registro -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Registrar Movimiento</h5>
            </div>
            <div class="card-body">
                <!-- Enviaremos los datos a guardar_movimiento.php -->
                <form method="POST" action="guardar_movimiento.php">
                    <div class="mb-3">
                        <label class="form-label">Producto</label>
                        <select name="id_producto" class="form-select" required>
                            <option value="">Seleccione un producto...</option>
                            <?php foreach($productos as $p): ?>
                                <option value="<?php echo $p['id_producto']; ?>">
                                    <?php echo htmlspecialchars($p['nombre']); ?> (Stock: <?php echo $p['stock_actual']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tipo de Movimiento</label>
                        <select name="tipo" class="form-select" required>
                            <option value="Entrada">Entrada (Aumentar stock)</option>
                            <option value="Salida">Salida (Disminuir stock)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Cantidad</label>
                        <!-- Validación HTML5: mínimo 1 para que no ingresen valores negativos ni ceros -->
                        <input type="number" name="cantidad" class="form-control" min="1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observación</label>
                        <textarea name="observacion" class="form-control" rows="2" placeholder="Ej: Compra a proveedor, Venta, Daño..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Registrar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Panel Derecho: Tabla de Historial -->
    <div class="col-md-8">
        <h4 class="mb-3">Últimos Movimientos</h4>
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Tipo</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Usuario</th>
                        <th>Observación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($movimientos) > 0): ?>
                        <?php foreach ($movimientos as $m): ?>
                            <tr>
                                <td><?php echo date('d-m-Y H:i', strtotime($m['fecha_hora'])); ?></td>
                                <td>
                                    <?php if($m['tipo'] == 'Entrada'): ?>
                                        <span class="badge bg-success">Entrada</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Salida</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($m['producto']); ?></td>
                                <td><?php echo $m['cantidad']; ?></td>
                                <td><?php echo htmlspecialchars($m['usuario']); ?></td>
                                <td><?php echo htmlspecialchars($m['observacion']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No hay movimientos registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const cantidad = parseInt(document.querySelector('input[name="cantidad"]').value);
    if (isNaN(cantidad) || cantidad <= 0) {
        e.preventDefault();
        alert('Validación JS: La cantidad del movimiento debe ser mayor a cero.');
    }
});
</script>

<?php include 'footer.php'; ?>
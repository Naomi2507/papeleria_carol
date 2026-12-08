<?php
require_once __DIR__ . '/proteger.php';
include __DIR__ . '/conexion.php';

$busqueda_prod = trim($_GET['q_prod'] ?? '');
$busqueda_segura = $conexion->real_escape_string($busqueda_prod);
$sql_productos = "SELECT * FROM productos";
if ($busqueda_prod !== '') {
    $sql_productos .= " WHERE codigo LIKE '%$busqueda_segura%' OR descripcion LIKE '%$busqueda_segura%' OR Descripcion LIKE '%$busqueda_segura%'";
}
$sql_productos .= " ORDER BY codigo ASC";
$resultado_productos = $conexion->query($sql_productos);

include __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">Inventario</div>
        <h1>Gestión de productos</h1>
        <p>Agrega, actualiza y busca productos.</p>
    </div>
</div>

<style>
.product-action-card{height:100%;padding:22px}
.product-action-icon{width:43px;height:43px;border-radius:12px;background:#e8f5ed;display:grid;place-items:center;font-size:21px;margin-bottom:13px}
.product-action-card h2{font-size:1.05rem;font-weight:800;color:#315b42;margin-bottom:5px}
.product-action-card .help-text{font-size:.83rem;color:#7b8798;margin-bottom:18px}
.product-action-card .form-label{margin-bottom:6px}
.stock-tip{background:#f1f8f3;border:1px solid #dceee1;border-radius:10px;padding:11px 13px;font-size:.8rem;color:#456b50}
.btn-edit-product{background:#e8f5ed;color:#17613a;border:1px solid #cfe6d6}
.btn-edit-product:hover{background:#d8eddf;color:#124c2e;border-color:#b8dcc3}
.stock-number{font-weight:750;color:#315b42}
@media(min-width:992px){.product-tools-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}}
</style>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <section class="card product-action-card">
            <div class="product-action-icon">📦</div>
            <h2>Registrar producto nuevo</h2>
            <p class="help-text">Añade un artículo al inventario.</p>
            <form method="POST" action="procesar.php" class="row g-3">
                <input type="hidden" name="accion" value="guardar_producto">
                <input type="hidden" name="volver" value="productos.php">
                <div class="col-12">
                    <label class="form-label" for="nuevo_codigo">Código del producto</label>
                    <input id="nuevo_codigo" type="text" name="codigo" class="form-control" placeholder="Ej. 7501234567890" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="nuevo_descripcion">Nombre o descripción</label>
                    <input id="nuevo_descripcion" type="text" name="descripcion" class="form-control" placeholder="Nombre del artículo" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="nuevo_precio">Precio de venta</label>
                    <div class="input-group"><span class="input-group-text">$</span><input id="nuevo_precio" type="number" min="0" step="0.01" name="precio" class="form-control" placeholder="0.00" required></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="nuevo_stock">Stock inicial</label>
                    <input id="nuevo_stock" type="number" min="0" name="cantidad" class="form-control" placeholder="Cantidad" required>
                </div>
                <div class="col-12"><button type="submit" class="btn btn-success w-100">＋ Registrar producto</button></div>
            </form>
        </section>
    </div>

    <div class="col-lg-6">
        <section class="card product-action-card">
            <div class="product-action-icon">🔄</div>
            <h2>Actualizar existencias</h2>
            <p class="help-text">Registra la cantidad total disponible.</p>
            <form method="POST" action="procesar.php" class="row g-3">
                <input type="hidden" name="accion" value="guardar_producto">
                <input type="hidden" name="volver" value="productos.php">
                <input type="hidden" name="descripcion" value="">
                <input type="hidden" name="precio" value="">
                <div class="col-12">
                    <label class="form-label" for="stock_codigo">Código del producto</label>
                    <input id="stock_codigo" type="text" name="codigo" class="form-control" placeholder="Escribe o escanea el código" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="stock_cantidad">Nueva existencia total</label>
                    <input id="stock_cantidad" type="number" min="0" name="cantidad" class="form-control" placeholder="Cantidad actualizada" required>
                </div>
                <div class="col-12"><button type="submit" class="btn btn-success w-100">Actualizar stock</button></div>
            </form>
        </section>
    </div>
</div>

<section class="card p-3 p-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h2 class="section-title mb-1">Buscar productos</h2></div>
        <span class="badge text-bg-light border">Inventario</span>
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md"><input type="search" name="q_prod" class="form-control" placeholder="Buscar por código o descripción..." value="<?php echo htmlspecialchars($busqueda_prod, ENT_QUOTES, 'UTF-8'); ?>"></div>
        <div class="col-auto"><button class="btn btn-success" type="submit">Buscar</button></div>
        <div class="col-auto"><a href="productos.php" class="btn btn-outline-secondary">Limpiar</a></div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Código</th><th>Descripción</th><th>Precio</th><th>Stock</th></tr></thead>
            <tbody>
            <?php if ($resultado_productos && $resultado_productos->num_rows > 0): ?>
                <?php while ($row = $resultado_productos->fetch_assoc()):
                    $codigo = (string)($row['codigo'] ?? '');
                    $descripcion = (string)($row['descripcion'] ?? ($row['Descripcion'] ?? 'Sin descripción'));
                    $precio = (float)($row['precio'] ?? ($row['Precio'] ?? 0));
                    $cantidad = (int)($row['cantidad'] ?? ($row['Cantidad'] ?? 0));
                ?>
                <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>$<?php echo number_format($precio, 2); ?></td>
                    <td><span class="stock-number"><?php echo $cantidad; ?></span> unidades</td>

                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No se encontraron productos.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

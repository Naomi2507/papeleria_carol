<?php
require_once __DIR__ . '/proteger.php';
include __DIR__ . '/conexion.php';
include __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">Inventario</div>
        <h1>Productos por ordenar</h1>
        <p>Reabastece o elimina productos agotados.</p>
    </div>
</div>

<style>
.btn-delete-zero{background:#fff0ef;color:#b42318;border:1px solid #f1c7c3;font-weight:650}
.btn-delete-zero:hover{background:#ffe2df;color:#8f1b13}
.btn-email-provider{background:#eaf5ee;color:#17613a;border:1px solid #cfe6d6;font-weight:650}
.btn-email-provider:hover{background:#d8eddf;color:#124c2e}
</style>

<section class="card p-3 p-lg-4" id="productosAgotados">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h2 class="section-title mb-1">Productos agotados</h2>
            <p class="text-muted small mb-0">Productos con existencia en cero.</p>
        </div>
        <span class="badge text-bg-danger">Stock: 0</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Código</th><th>Descripción</th><th>Stock</th><th>Proveedor</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php
            $sql_faltantes = "SELECT p.codigo,
                                     COALESCE(p.descripcion, p.Descripcion) AS descrip,
                                     COALESCE(p.cantidad, p.Cantidad) AS cant,
                                     COALESCE(pr.empresa, pr.Empresa) AS empresa_prov,
                                     COALESCE(pr.correo, pr.Correo) AS correo_prov
                              FROM productos p
                              LEFT JOIN proveedores pr ON p.codigo = pr.codigo
                              WHERE COALESCE(p.cantidad, p.Cantidad) = 0
                              ORDER BY p.codigo ASC";
            $res_faltantes = $conexion->query($sql_faltantes);
            if ($res_faltantes && $res_faltantes->num_rows > 0):
                while ($f = $res_faltantes->fetch_assoc()):
                    $cod = (string)($f['codigo'] ?? '');
                    $desc = (string)($f['descrip'] ?? 'Sin descripción');
                    $empresa = (string)($f['empresa_prov'] ?? 'Sin proveedor registrado');
                    $correo = (string)($f['correo_prov'] ?? '');
            ?>
                <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($cod, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="badge text-bg-danger">0 unidades</span></td>
                    <td><?php echo htmlspecialchars($empresa, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="text-end">
                        <?php if ($correo !== '' && filter_var($correo, FILTER_VALIDATE_EMAIL)): 
                            $asunto = 'Solicitud de reabastecimiento';
                            $cuerpo = "Hola, buen día.\r\n\r\nEsperamos que se encuentren muy bien. Nos gustaría solicitar su apoyo para reabastecer el siguiente producto:\r\n\r\nProducto: " . $desc . "\r\nCantidad: \r\n\r\nMuchas gracias. Quedamos atentos a su respuesta.\r\n\r\nSaludos,\r\nPapelería Carol";
                            $gmailCompose = 'https://mail.google.com/mail/?view=cm&fs=1&to=' . rawurlencode($correo) . '&su=' . rawurlencode($asunto) . '&body=' . rawurlencode($cuerpo);
                        ?>
                            <a class="btn btn-sm btn-email-provider me-1" href="<?php echo htmlspecialchars($gmailCompose, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">✉️ Solicitar</a>
                        <?php else: ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary me-1" disabled title="Registra un correo para este proveedor">Sin correo</button>
                        <?php endif; ?>
                        <form method="POST" action="procesar.php" class="d-inline m-0" @submit.prevent="confirmarEliminacion($event)">
                            <input type="hidden" name="accion" value="eliminar_producto">
                            <input type="hidden" name="volver" value="ordenar.php">
                            <input type="hidden" name="codigo_eliminar" value="<?php echo htmlspecialchars($cod, ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="submit" class="btn btn-sm btn-delete-zero">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr><td colspan="5" class="text-center text-success fw-semibold py-4">✅ No hay productos agotados. ¡Tu inventario está al día!</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
if (window.Vue) {
    Vue.createApp({
        methods: {
            confirmarEliminacion(evento) {
                const formulario = evento.target;
                const codigo = formulario.querySelector('[name="codigo_eliminar"]')?.value || '';
                if (!codigo) return;
                const confirmado = confirm('¿Seguro que deseas eliminar el producto ' + codigo + '?\n\nEsta acción no se puede deshacer.');
                if (confirmado) formulario.submit();
            }
        }
    }).mount('#productosAgotados');
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>

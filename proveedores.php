<?php
require_once __DIR__ . '/proteger.php';
include("conexion.php");
$busqueda_prov = $_GET['q_prov'] ?? '';
$sql_proveedores = "SELECT * FROM proveedores WHERE codigo LIKE '%$busqueda_prov%' OR empresa LIKE '%$busqueda_prov%' OR Empresa LIKE '%$busqueda_prov%'";
$resultado_proveedores = $conexion->query($sql_proveedores);
include("includes/header.php");
?>
<div class="page-heading"><div><div class="eyebrow">Catálogos</div><h1>Gestión de proveedores</h1><p>Registra, consulta y administra los datos de las empresas proveedoras.</p></div></div>
                <!-- Proveedores -->
                <div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card shadow-sm p-4 border-0">
                                <h5 class="mb-3">Añadir o modificar proveedor</h5>
                                <form method="POST" action="procesar.php">
                                    <input type="hidden" name="accion" value="guardar_proveedor"><input type="hidden" name="volver" value="proveedores.php">
                                    <div class="mb-3"><input type="text" name="codigo_prov" class="form-control" placeholder="Código (Relación producto)" required></div>
                                    <div class="mb-3"><input type="text" name="empresa" class="form-control" placeholder="Nombre Empresa" required></div>
                                    <div class="mb-3"><input type="email" name="correo" class="form-control" placeholder="Correo Electrónico" required></div>
                                    <button type="submit" class="btn btn-primary w-100">💾 Guardar / Actualizar</button>
                                </form>
                                <hr class="my-3">
                                <h6 class="text-danger">Eliminar Proveedor</h6>
                                <form method="POST" action="procesar.php" onsubmit="return confirm('¿Seguro que deseas eliminar este proveedor?');">
                                    <input type="hidden" name="accion" value="eliminar_proveedor"><input type="hidden" name="volver" value="proveedores.php">
                                    <div class="input-group">
                                        <input type="text" name="codigo_prov_eliminar" class="form-control" placeholder="Código del proveedor" required>
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card shadow-sm p-4 border-0">
                                <form method="GET" class="input-group mb-3">
                                    <input type="text" name="q_prov" class="form-control" placeholder="Buscar por código o empresa..." value="<?php echo htmlspecialchars($busqueda_prov); ?>">
                                    <button class="btn btn-outline-primary" type="submit">🔍 Buscar</button>
                                    <a href="proveedores.php" class="btn btn-outline-secondary">Limpiar</a>
                                </form>
                                <div class="table-responsive">
                                    <table class="table table-striped align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Código</th>
                                                <th>Empresa</th>
                                                <th>Correo</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            if ($resultado_proveedores) {
                                                while($row = $resultado_proveedores->fetch_assoc()) { 
                                                    $codigo = $row['codigo'] ?? '';
                                                    $empresa = $row['empresa'] ?? ($row['Empresa'] ?? 'Sin empresa');
                                                    $correo = $row['correo'] ?? ($row['Correo'] ?? 'Sin correo');
                                            ?>
                                            <tr>
                                                <td><?php echo $codigo; ?></td>
                                                <td><?php echo $empresa; ?></td>
                                                <td><?php echo $correo; ?></td>
                                            </tr>
                                            <?php 
                                                }
                                            } 
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<?php include("includes/footer.php"); ?>
<?php
require_once __DIR__ . '/proteger.php';
include("conexion.php");
$mensaje = "";
$mensaje = "";

if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    if ($accion == 'procesar_venta_multiple') {
        $productos_json = $_POST['productos_json'] ?? '';
        $carrito = json_decode($productos_json, true);

        if (!empty($carrito)) {
            $conexion->begin_transaction();
            try {
                foreach ($carrito as $item) {
                    $codigo = $item['codigo'];
                    $cant_vendida = intval($item['cantidad']);

                    $res = $conexion->query("SELECT cantidad FROM productos WHERE codigo = '$codigo'");
                    if (!$res) {
                        $res = $conexion->query("SELECT Cantidad FROM productos WHERE codigo = '$codigo'");
                    }

                    if ($res && $row = $res->fetch_assoc()) {
                        $stock_actual = intval($row['cantidad'] ?? ($row['Cantidad'] ?? 0));
                        if ($stock_actual >= $cant_vendida) {
                            $nuevo_stock = $stock_actual - $cant_vendida;
                            $conexion->query("UPDATE productos SET cantidad = $nuevo_stock WHERE codigo = '$codigo'");
                            $conexion->query("UPDATE productos SET Cantidad = $nuevo_stock WHERE codigo = '$codigo'");
                        }
                    }
                }
                $conexion->commit();
                $mensaje = "<div class='alert alert-success alert-dismissible fade show' role='alert'>¡Venta cobrada con éxito! El inventario ha sido actualizado.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
            } catch (Exception $e) {
                $conexion->rollback();
                $mensaje = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Error al procesar la venta.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
            }
        }
    }

    // Registrar un producto nuevo o actualizar el stock de uno existente.
    if ($accion == 'guardar_producto') {
        $codigo = trim($_POST['codigo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio_texto = trim((string)($_POST['precio'] ?? ''));
        $precio = (float)$precio_texto;
        $cantidad = filter_var($_POST['cantidad'] ?? null, FILTER_VALIDATE_INT);

        if ($codigo === '' || $cantidad === false || $cantidad === null || $cantidad < 0) {
            $mensaje = "<div class='alert alert-danger'>Escribe un código y una cantidad válida (cero o mayor).</div>";
        } else {
            $codigo_sql = $conexion->real_escape_string($codigo);
            $checar = $conexion->query("SELECT codigo FROM productos WHERE codigo = '$codigo_sql' LIMIT 1");
            if ($checar && $checar->num_rows > 0) {
                $actualizar = $conexion->prepare("UPDATE productos SET cantidad = ? WHERE codigo = ?");
                if (!$actualizar) $actualizar = $conexion->prepare("UPDATE productos SET Cantidad = ? WHERE codigo = ?");
                if ($actualizar) {
                    $actualizar->bind_param('is', $cantidad, $codigo);
                    if ($actualizar->execute()) {
                        $mensaje = "<div class='alert alert-success'>Existencias actualizadas correctamente.</div>";
                    } else {
                        $mensaje = "<div class='alert alert-danger'>No se pudo actualizar el stock. Verifica la estructura de la tabla productos.</div>";
                    }
                    $actualizar->close();
                } else {
                    $mensaje = "<div class='alert alert-danger'>No se pudo preparar la actualización del stock.</div>";
                }
            } elseif ($descripcion === '' || $precio_texto === '' || !is_numeric($precio_texto) || $precio < 0) {
                $mensaje = "<div class='alert alert-warning'>El producto no existe. Para registrarlo, completa también su descripción y precio.</div>";
            } else {
                $insertar = $conexion->prepare("INSERT INTO productos (codigo, descripcion, precio, cantidad) VALUES (?, ?, ?, ?)");
                if (!$insertar) $insertar = $conexion->prepare("INSERT INTO productos (codigo, Descripcion, Precio, Cantidad) VALUES (?, ?, ?, ?)");
                if ($insertar) {
                    $insertar->bind_param('ssdi', $codigo, $descripcion, $precio, $cantidad);
                    if ($insertar->execute()) {
                        $mensaje = "<div class='alert alert-success'>Producto registrado correctamente.</div>";
                    } else {
                        $mensaje = "<div class='alert alert-danger'>No se pudo registrar el producto. Revisa los datos y vuelve a intentarlo.</div>";
                    }
                    $insertar->close();
                } else {
                    $mensaje = "<div class='alert alert-danger'>No se pudo preparar el registro del producto.</div>";
                }
            }
        }
    }

    // Modificar nombre y precio: proteger.php exige una sesión iniciada; no hay segunda contraseña.
    if ($accion == 'modificar_avanzado') {
        $codigo = trim($_POST['codigo_adv'] ?? '');
        $descripcion = trim($_POST['descripcion_adv'] ?? '');
        $precio_texto = trim((string)($_POST['precio_adv'] ?? ''));

        if ($codigo === '' || $descripcion === '' || $precio_texto === '' || !is_numeric($precio_texto) || (float)$precio_texto < 0) {
            $mensaje = "<div class='alert alert-danger'>Completa una descripción y un precio válido para guardar los cambios.</div>";
        } else {
            $precio = (float)$precio_texto;
            $actualizar = $conexion->prepare("UPDATE productos SET descripcion = ?, precio = ? WHERE codigo = ?");
            if (!$actualizar) $actualizar = $conexion->prepare("UPDATE productos SET Descripcion = ?, Precio = ? WHERE codigo = ?");
            if ($actualizar) {
                $actualizar->bind_param('sds', $descripcion, $precio, $codigo);
                if ($actualizar->execute() && $actualizar->affected_rows >= 0) {
                    $mensaje = "<div class='alert alert-success'>Nombre y precio actualizados correctamente.</div>";
                } else {
                    $mensaje = "<div class='alert alert-danger'>No se pudieron guardar los cambios del producto.</div>";
                }
                $actualizar->close();
            } else {
                $mensaje = "<div class='alert alert-danger'>No se pudo preparar la modificación. Verifica los nombres de las columnas.</div>";
            }
        }
    }

    // eliminar producto
    if ($accion == 'eliminar_producto') {
        $codigo = strtoupper(trim($_POST['codigo_eliminar'] ?? ''));

        $columna_stock = 'cantidad';
        $stmt = $conexion->prepare("SELECT cantidad FROM productos WHERE codigo = ?");
        if (!$stmt) {
            $columna_stock = 'Cantidad';
            $stmt = $conexion->prepare("SELECT Cantidad FROM productos WHERE codigo = ?");
        }

        if ($stmt) {
            $stmt->bind_param("s", $codigo);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado && $resultado->num_rows > 0) {
                $producto = $resultado->fetch_assoc();
                $stock = intval($producto[$columna_stock]);

                if ($stock === 0) {
                    $eliminar = $conexion->prepare(
                        "DELETE FROM productos WHERE codigo = ? AND $columna_stock = 0"
                    );
                    if ($eliminar) {
                        $eliminar->bind_param("s", $codigo);
                        $eliminar->execute();
                        if ($eliminar->affected_rows > 0) {
                            $mensaje = "<div class='alert alert-success'>¡Producto eliminado correctamente!</div>";
                        } else {
                            $mensaje = "<div class='alert alert-danger'>No se eliminó el producto. Verifica nuevamente su stock.</div>";
                        }
                        $eliminar->close();
                    } else {
                        $mensaje = "<div class='alert alert-danger'>No fue posible preparar la eliminación del producto.</div>";
                    }
                } else {
                    $mensaje = "<div class='alert alert-danger'>❌ No se puede eliminar este producto porque todavía tiene $stock unidades en existencia. El stock debe ser 0.</div>";
                }
            } else {
                $mensaje = "<div class='alert alert-warning'>El código del producto no existe.</div>";
            }
            $stmt->close();
        } else {
            $mensaje = "<div class='alert alert-danger'>No se pudo consultar el stock. Verifica el nombre de la columna en la base de datos.</div>";
        }
    }

    // guardar o actualizar proveedor
    if ($accion == 'guardar_proveedor') {
        $codigo = trim($_POST['codigo_prov'] ?? '');
        $empresa = trim($_POST['empresa'] ?? '');
        $correo = trim($_POST['correo'] ?? '');

        if (!empty($codigo)) {
            $verificar = $conexion->query("SELECT * FROM proveedores WHERE codigo = '$codigo'");
            
            if ($verificar && $verificar->num_rows > 0) {
                $conexion->query("UPDATE proveedores SET empresa = '$empresa', correo = '$correo' WHERE codigo = '$codigo'");
                $conexion->query("UPDATE proveedores SET Empresa = '$empresa', Correo = '$correo' WHERE codigo = '$codigo'");
                $msg_prov = "¡Proveedor actualizado correctamente!";
            } else {
                $sql = "INSERT INTO proveedores (codigo, empresa, correo) VALUES ('$codigo', '$empresa', '$correo')";
                if(!$conexion->query($sql)) {
                    $sql = "INSERT INTO proveedores (codigo, Empresa, Correo) VALUES ('$codigo', '$empresa', '$correo')";
                    $conexion->query($sql);
                }
                $msg_prov = "¡Proveedor registrado correctamente!";
            }
            $mensaje = "<div class='alert alert-success alert-dismissible fade show' role='alert'>$msg_prov<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
    }

    // eliminar proveedor
    if ($accion == 'eliminar_proveedor') {
        $codigo = trim($_POST['codigo_prov_eliminar'] ?? '');
        $conexion->query("DELETE FROM proveedores WHERE codigo = '$codigo'");
        $mensaje = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>Proveedor eliminado.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}


$_SESSION['mensaje'] = $mensaje;
$volver = $_POST['volver'] ?? 'index.php';
$permitidas = ['index.php','venta.php','ordenar.php','productos.php','proveedores.php'];
if (!in_array($volver, $permitidas, true)) { $volver = 'index.php'; }
header("Location: " . $volver);
exit;
?>

<?php require_once __DIR__ . '/proteger.php'; include("conexion.php"); include("includes/header.php"); ?>
<div class="page-heading"><div><div class="eyebrow">Ventas</div><h1>Punto de venta</h1><p>Agrega los artículos del cliente y registra su compra.</p></div></div>
        <!--punto de venta-->
        <div id="ventaSection" class="mb-5">
            <h2 class="text-primary fw-bold mb-3">🛒 Punto de Venta (Lista y Ticket del Cliente)</h2>
            <div class="row g-4">
                
                <div class="col-md-5">
                    <div class="card shadow-sm p-4 border-0 position-relative">
                        <h4 class="h5 mb-3 text-secondary">Buscar Producto</h4>
                        
                        <input type="hidden" id="prodCodigo">
                        <input type="hidden" id="prodPrecio">
                        <input type="hidden" id="prodStock">

                        <div class="mb-3 position-relative">
                            <label class="form-label fw-bold">🔍 Escribe el producto:</label>
                            <input type="text" id="buscadorInput" class="form-control" placeholder="Ej. Lápiz, Libreta, Borrador..." autocomplete="off" onkeyup="buscarProductos(this.value)">
                            <div id="listaSugerencias" class="list-group d-none"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Producto seleccionado:</label>
                            <input type="text" id="prodNombreMostrar" class="form-control bg-white fw-bold text-primary" readonly placeholder="Ninguno seleccionado">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cantidad:</label>
                            <input type="number" id="cantidadInput" class="form-control" value="1" min="1">
                        </div>
                        <button type="button" id="btnAgregar" class="btn btn-success w-100 fw-bold" onclick="agregarAlTicket()" disabled>➕ Agregar a la lista</button>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="card shadow-sm p-4 border-0">
                        <h4 class="h5 mb-3 text-secondary">📋 Lista de Productos del Cliente</h4>
                        <div class="table-responsive mb-3" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-sm table-striped align-middle" id="tablaTicket">
                                <thead class="table-dark sticky-top">
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cant.</th>
                                        <th>Precio</th>
                                        <th>Subtotal</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="cuerpoTicket">
                                    <tr><td colspan="5" class="text-center text-muted">No hay productos en la lista</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded mb-3 border">
                            <h4 class="mb-0 fw-bold text-dark">Total a Pagar:</h4>
                            <h3 class="mb-0 fw-bold text-primary" id="totalPagar">$0.00</h3>
                        </div>

                        <form method="POST" action="procesar.php" id="formVenta">
                            <input type="hidden" name="volver" value="venta.php">
                            <input type="hidden" name="accion" value="procesar_venta_multiple">
                            <input type="hidden" name="productos_json" id="productosJson">
                            <button type="button" class="btn btn-primary w-100 fw-bold py-2" onclick="cobrarVenta()">💰 Cobrar y Actualizar Inventario</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>


<?php
$res_js = $conexion->query("SELECT * FROM productos");
?>
    <script>
    const catalogoProductos = [
        <?php 
        $res_js = $conexion->query("SELECT * FROM productos");
        if ($res_js) {
            while($p = $res_js->fetch_assoc()) {
                $codigo = $p['codigo'] ?? '';
                $descripcion = addslashes($p['descripcion'] ?? ($p['Descripcion'] ?? 'Sin descripción'));
                $precio = floatval($p['precio'] ?? ($p['Precio'] ?? 0));
                $stock = intval($p['cantidad'] ?? ($p['Cantidad'] ?? 0));
                echo "{codigo: '$codigo', descripcion: '$descripcion', precio: $precio, stock: $stock},";
            }
        }
        ?>
    ];

    function buscarProductos(texto) {
        let lista = document.getElementById('listaSugerencias');
        lista.innerHTML = "";
        
        if (texto.trim() === "") {
            lista.classList.add('d-none');
            return;
        }

        let filtro = texto.toLowerCase();
        let encontrados = catalogoProductos.filter(p => p.descripcion.toLowerCase().includes(filtro) || p.codigo.toLowerCase().includes(filtro));

        if (encontrados.length === 0) {
            lista.innerHTML = `<div class="list-group-item text-muted">No se encontraron productos</div>`;
            lista.classList.remove('d-none');
            return;
        }

        encontrados.forEach(p => {
            let item = document.createElement('a');
            item.className = "list-group-item list-group-item-action d-flex justify-content-between align-items-center";
            
            if (p.stock <= 0) {
                item.innerHTML = `<span>${p.descripcion} (\$${p.precio.toFixed(2)})</span> <span class="badge bg-danger">🔴 AGOTADO</span>`;
                item.onclick = function() {
                    alert("Este producto está AGOTADO y no se puede vender.");
                };
            } else {
                item.innerHTML = `<span>${p.descripcion} (\$${p.precio.toFixed(2)})</span> <span class="badge bg-success">Stock: ${p.stock}</span>`;
                item.onclick = function() {
                    seleccionarProducto(p.codigo, p.descripcion, p.precio, p.stock);
                };
            }
            lista.appendChild(item);
        });

        lista.classList.remove('d-none');
    }

    function seleccionarProducto(codigo, descripcion, precio, stock) {
        document.getElementById('prodCodigo').value = codigo;
        document.getElementById('prodPrecio').value = precio;
        document.getElementById('prodStock').value = stock;
        document.getElementById('prodNombreMostrar').value = descripcion + " ($" + precio.toFixed(2) + ")";
        
        document.getElementById('buscadorInput').value = "";
        document.getElementById('listaSugerencias').classList.add('d-none');
        document.getElementById('btnAgregar').removeAttribute('disabled');
    }

    let carrito = [];

    function agregarAlTicket() {
        let codigo = document.getElementById('prodCodigo').value;
        let nombre = document.getElementById('prodNombreMostrar').value;
        let precio = parseFloat(document.getElementById('prodPrecio').value);
        let stock = parseInt(document.getElementById('prodStock').value);
        let cantidad = parseInt(document.getElementById('cantidadInput').value);

        if (!codigo) {
            alert("Por favor selecciona un producto de la lista.");
            return;
        }

        if (cantidad > stock) {
            alert("La cantidad solicitada supera el stock disponible (" + stock + ").");
            return;
        }

        let index = carrito.findIndex(item => item.codigo === codigo);
        if (index !== -1) {
            if (carrito[index].cantidad + cantidad > stock) {
                alert("No hay suficiente stock disponible para agregar más.");
                return;
            }
            carrito[index].cantidad += cantidad;
        } else {
            carrito.push({ codigo, nombre, precio, cantidad });
        }

        actualizarTablaTicket();

        document.getElementById('prodCodigo').value = "";
        document.getElementById('prodPrecio').value = "";
        document.getElementById('prodStock').value = "";
        document.getElementById('prodNombreMostrar').value = "";
        document.getElementById('btnAgregar').setAttribute('disabled', 'true');
    }

    function eliminarDelTicket(index) {
        carrito.splice(index, 1);
        actualizarTablaTicket();
    }

    function actualizarTablaTicket() {
        let cuerpo = document.getElementById('cuerpoTicket');
        let totalPagar = 0;
        cuerpo.innerHTML = "";

        if (carrito.length === 0) {
            cuerpo.innerHTML = `<tr><td colspan="5" class="text-center text-muted">No hay productos en la lista</td></tr>`;
            document.getElementById('totalPagar').innerText = "$0.00";
            return;
        }

        carrito.forEach((item, index) => {
            let subtotal = item.precio * item.cantidad;
            totalPagar += subtotal;

            cuerpo.innerHTML += `
                <tr>
                    <td>${item.nombre}</td>
                    <td>${item.cantidad}</td>
                    <td>\$${item.precio.toFixed(2)}</td>
                    <td>\$${subtotal.toFixed(2)}</td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="eliminarDelTicket(${index})">❌</button></td>
                </tr>
            `;
        });

        document.getElementById('totalPagar').innerText = "$" + totalPagar.toFixed(2);
    }

    function cobrarVenta() {
        if (carrito.length === 0) {
            alert("La lista del cliente está vacía.");
            return;
        }

        document.getElementById('productosJson').value = JSON.stringify(carrito);
        document.getElementById('formVenta').submit();
    }
    </script>
<?php include("includes/footer.php"); ?>
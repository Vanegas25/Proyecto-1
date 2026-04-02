<?php require_once "config/conexion.php"; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #c9def3;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table thead {
            background-color: #212529;
            color: white;
        }

        #codigo:hover {
            border-color: #28a745;
        }

        #scanner {
            display: none;
            /* oculto por CSS, el JS lo muestra */
            width: 80%;

            height: 200px;
            overflow: hidden;
            border-radius: 8px;
            border: 2px solid #28a745;
            margin-top: 12px;
        }

        #scanner video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #scanner canvas {
            width: 100% !important;
            height: 100% !important;
        }

        .product {
            background: #f9fafb;
            padding: 25px;
            border-radius: 18px;

            box-shadow:
                8px 8px 20px rgba(0, 0, 0, 0.12),
                4px 4px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1"><i class="bi bi-cpu"></i> TechStore Admin</span>
        </div>
    </nav>

    <div class="container">
        <div class="row">

            <!-- 📝 FORMULARIO -->
            <div class="col-md-5">
                <div class="card p-3 product">
                    <h5 class="mb-3">Nuevo Producto</h5>

                    <form action="model/registrar.php" method="post" enctype="multipart/form-data">

                        <input type="hidden" name="id">

                        <div class="mb-2">
                            <label>Código de barras</label>
                            <div class="input-group">
                                <input type="text" name="codigo" id="codigo" class="form-control" required>
                                <button type="button" class="btn btn-success" onclick="iniciarEscaneo()">
                                    <i class="bi bi-upc-scan"></i> Escanear
                                </button>
                            </div>
                        </div>

                        <!-- El scanner va aquí, dentro del form pero fuera del input-group -->
                        <div id="scanner"></div>

                        <div class="mb-2">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Unidad</label>
                            <input type="text" name="unidad" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Categoría</label>
                            <select name="categoria" class="form-select" required>
                                <option value="" disabled selected>Seleccione</option>
                                <?php
                                $cat = $conexion->query("SELECT * FROM categoria");
                                while ($c = $cat->fetch_object()) {
                                    echo "<option value='$c->idCategoria'>$c->nombreCat</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Costo de Venta</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Precio de Venta</label>
                            <input type="number" step="0.01" name="venta" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" required></textarea>
                        </div>

                        <div class="mb-2">
                            <label>Imagen</label>
                            <input type="file" name="imagen" class="form-control" accept=".jpg,.jpeg,.png" required>
                        </div>

                        <div id="mensaje"></div>

                        <button class="btn btn-primary w-100 mt-2" name="btnregistrar">
                            <i class="bi bi-save"></i> Guardar
                        </button>

                    </form>
                </div>
            </div>

            <!-- 📊 TABLA -->
            <div class="col-md-7">
                <div class="card p-3 product">

                    <h5 class="mb-3 text-center text-success">Lista de Productos</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Imagen</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = $conexion->query("
                                    SELECT p.*, c.nombreCat 
                                    FROM productos p 
                                    LEFT JOIN categoria c ON p.idCategoria = c.idCategoria
                                ");
                                while ($datos = $sql->fetch_object()) { ?>
                                    <tr>
                                        <td><?= $datos->idProducto; ?></td>
                                        <td><?= $datos->nombre; ?></td>
                                        <td><?= $datos->nombreCat; ?></td>
                                        <td>$<?= number_format($datos->precioCosto, 2); ?></td>
                                        <td>
                                            <img src="<?= 'http://localhost/Proyecto%201/imagenes/' . $datos->imagen ?>" width="60" height="70">
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-outline-warning btn-sm" onclick="editarProducto(<?= $datos->idProducto; ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="eliminarProducto(<?= $datos->idProducto; ?>)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
            <div class="modal fade" id="modalEditar" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Editar Producto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <form id="formEditar">

                                <input type="hidden" id="edit_id">

                                <div class="mb-2">
                                    <label>Nombre</label>
                                    <input type="text" id="edit_nombre" class="form-control">
                                </div>

                                <div class="mb-2">
                                    <label>Unidad</label>
                                    <input type="text" id="edit_unidad" class="form-control">
                                </div>

                                <div class="mb-2">
                                    <label>Precio</label>
                                    <input type="number" id="edit_precio" class="form-control">
                                </div>

                            </form>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-primary" onclick="guardarEdicion()">Guardar</button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>

    <script>
        function editarProducto(id) {

            fetch("controllers/obtenerProductoController.php?id=" + id)
                .then(res => res.json())
                .then(data => {

                    // llenar inputs
                    document.getElementById("edit_id").value = data.idProducto;
                    document.getElementById("edit_nombre").value = data.nombre;
                    document.getElementById("edit_unidad").value = data.unidad;
                    document.getElementById("edit_precio").value = data.precioCosto;

                    // abrir modal
                    let modal = new bootstrap.Modal(document.getElementById('modalEditar'));
                    modal.show();
                });
        }

        function eliminarProducto(id) {
            if (confirm('¿Desea eliminar este producto?')) {
                alert('Eliminar producto ID: ' + id);
            }
        }
    </script>

    <script>
        let timeout;

        // 🔎 BUSCAR AUTOMÁTICO
        document.getElementById("codigo").addEventListener("input", function() {
            let codigo = this.value.trim();

            clearTimeout(timeout);

            // 🧹 Si borra el código, limpia todo
            if (codigo === "") {
                limpiarFormulario();
                return;
            }

            timeout = setTimeout(() => {

                console.log("Buscando:", codigo);

                fetch("controllers/ProductoController.php?codigo=" + encodeURIComponent(codigo))
                    .then(res => res.json())
                    .then(data => {

                        let mensaje = document.getElementById("mensaje");

                        if (data.existe) {

                            // ✅ RELLENAR
                            document.querySelector("[name='nombre']").value = data.nombre;
                            document.querySelector("[name='unidad']").value = data.unidad;
                            document.querySelector("[name='descripcion']").value = data.descripcion;

                            // 🔒 BLOQUEAR
                            document.querySelector("[name='nombre']").readOnly = true;
                            document.querySelector("[name='unidad']").readOnly = true;
                            document.querySelector("[name='descripcion']").readOnly = true;

                            mensaje.innerHTML = `
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill fs-5"></i>
                                    <div>
                                        <strong>Producto encontrado</strong><br>
                                        <small>Este código ya existe en la base de datos.</small>
                                    </div>
                                </div>`;
                            mensaje.className = "alert alert-success mt-2";

                        } else {

                            limpiarFormulario(false); // limpia campos pero no el código

                            mensaje.innerHTML = `
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                                    <div>
                                        <strong>Producto no encontrado</strong><br>
                                        <small>Este código no existe, puedes registrarlo como nuevo.</small>
                                    </div>
                                </div>`;
                            mensaje.className = "alert alert-warning mt-2";
                        }

                    })
                    .catch(err => {
                        console.error("Error en fetch:", err);
                        document.getElementById("mensaje").innerHTML = `
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-wifi-off fs-5"></i>
                                <div>
                                    <strong>Error de conexión</strong><br>
                                    <small>No se pudo consultar el servidor.</small>
                                </div>
                            </div>`;
                        document.getElementById("mensaje").className = "alert alert-danger mt-2";
                    });

            }, 400);
        });

        // 🧹 FUNCIÓN REUTILIZABLE PARA LIMPIAR
        function limpiarFormulario(limpiarCodigo = true) {
            if (limpiarCodigo) {
                document.getElementById("codigo").value = "";
            }
            document.querySelector("[name='nombre']").value = "";
            document.querySelector("[name='unidad']").value = "";
            document.querySelector("[name='descripcion']").value = "";

            document.querySelector("[name='nombre']").readOnly = false;
            document.querySelector("[name='unidad']").readOnly = false;
            document.querySelector("[name='descripcion']").readOnly = false;

            document.getElementById("mensaje").innerHTML = "";
            document.getElementById("mensaje").className = "";
        }

        // 📱 ESCÁNER
        function iniciarEscaneo() {
            document.getElementById("scanner").style.display = "block";

            let detectado = false;

            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: document.querySelector('#scanner'),
                    constraints: {
                        facingMode: "environment"
                    }
                },
                decoder: {
                    readers: ["ean_reader"]
                }
            }, function(err) {
                if (err) {
                    console.error("Error al iniciar cámara:", err);
                    alert("No se pudo acceder a la cámara. Verifica los permisos.");
                    document.getElementById("scanner").style.display = "none";
                    return;
                }
                Quagga.start();
            });

            Quagga.onDetected(function(data) {
                if (detectado) return;
                detectado = true;

                let codigo = data.codeResult.code;
                console.log("Código escaneado:", codigo);

                let input = document.getElementById("codigo");
                input.value = codigo;

                input.dispatchEvent(new Event('input'));

                Quagga.stop();
                document.getElementById("scanner").style.display = "none";
            });
        }
    </script>

</body>

</html>
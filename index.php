<?php require_once "conexion.php";
?>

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
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table thead {
            background-color: #212529;
            color: white;
        }

        .box {
            box-shadow: 5px 10px 25px rgba(0, 0, 0, 0.3);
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
                <div class="card p-3 shadow-sm">
                    <h5 class="mb-3">Nuevo Producto</h5>

                    <form action="registrar.php" method="post" enctype="multipart/form-data">

                        <input type="hidden" name="id">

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

                            <option value="" disabled>Seleccione</option>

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
                            <input type="number" name="precio" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Precio de Venta</label>
                            <input type="number" name="venta" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" required></textarea>
                        </div>

                        <div class="mb-2">
                            <label>Imagen</label>
                            <input type="file" name="imagen" class="form-control" required>
                        </div>

                        <button class="btn btn-primary w-100 mt-2" name="btnregistrar">
                            Guardar
                        </button>

                    </form>
                </div>
            </div>


            <!-- 📊 TABLA -->
            <div class="col-md-7">
                <div class="card p-3 shadow-sm">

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
                                $sql = $conexion->query("SELECT * FROM productos");

                                while ($datos = $sql->fetch_object()) { ?>
                                    <tr>
                                        <td><?= $datos->idProducto; ?></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <img src="<?= $datos->imagen; ?>" width="60">
                                        </td>
                                        <td class="text-center"> <button class="btn btn-outline-warning btn-sm" onclick="editarProducto(<?= $datos->idProducto; ?>)"> 
                                        <i class="bi bi-pencil"></i> </button>
                                         <button class="btn btn-outline-danger btn-sm" onclick="eliminarProducto(<?= $datos->idProducto; ?>)"> <i class="bi bi-trash"></i> </button> </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function prepararFormulario(accion) {
            const titulo = document.getElementById('tituloModal');
            const form = document.getElementById('formProducto');
            form.reset();
            if (accion === 'crear') {
                titulo.innerText = "Agregar Nuevo Dispositivo";
            } else {
                titulo.innerText = "Editar Producto";
            }
        }

        function editarProducto(id) {
            alert('Aquí cargarías los datos del producto con ID ' + id + ' para editar');
        }

        function eliminarProducto(id) {
            if (confirm('¿Desea eliminar este producto?')) {
                alert('Aquí enviarías el ID ' + id + ' al backend para eliminarlo');
            }
        }
    </script>

</body>

</html>
<?php

require_once "../config/conexion.php";

if (!empty($_POST['btnregistrar'])) {

    $nombre = $_POST['nombre'];
    $unidad = $_POST['unidad'];
    $categoria = $_POST['categoria'];
    $marca = $_POST['marca'];
    $precio = $_POST['precio'];
    $venta = $_POST['venta'];
    $descripcion = $_POST['descripcion'];

    $imagen = $_FILES["imagen"]["tmp_name"];
    $nombreImagen = $_FILES["imagen"]["name"];
    $tipoImagen = strtolower(pathinfo($nombreImagen, PATHINFO_EXTENSION));
    $tamañoImagen = $_FILES["imagen"]["size"];
    $directorio = $_SERVER['DOCUMENT_ROOT'] . "/Proyecto 1/imagenes/";

    if ($tipoImagen == "jpg" || $tipoImagen == "jpeg" || $tipoImagen == "png") {


        $conexion->query("
            INSERT INTO productos(nombre, unidad, descripcion, categoria, precioCosto, precioVenta, imagen)
            VALUES('$nombre','$unidad','$descripcion','$categoria','$precio','$venta','')
        ");

        $idRegistro = $conexion->insert_id;


        $ruta = $directorio . $idRegistro . "." . $tipoImagen;
        $rutaBD = $idRegistro . "." . $tipoImagen;



        if (move_uploaded_file($imagen, $ruta)) {


            $conexion->query("UPDATE productos SET imagen='$rutaBD' WHERE id='$idRegistro'");

            echo "<div class='alert alert-success'>Producto e imagen registrados correctamente 😎</div>";
        } else {
            echo "<div class='alert alert-danger'>Error al subir la imagen</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Solo se permiten JPG, JPEG y PNG</div>";
    }
}
?>

<script>
    history.replaceState(null, null, window.location.pathname);
</script>

<?php
header("Location: index.php");
exit();
?>
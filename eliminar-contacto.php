<?php
include 'data/conexion.php';
include 'components/layout/header.php';

$libreria = new DBGestionLibreria();

if (!empty($_GET["id"])) {

    $id = intval($_GET["id"]);

    if ($libreria->deleteContacto($id)) {
        echo "<div class='alert alert-success'>Contacto eliminado correctamente</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al eliminar</div>";
    }

} else {
    echo "<div class='alert alert-warning'>No se recibió un ID válido</div>";
}
?>
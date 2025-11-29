<?php
include 'data/conexion.php';

include 'components/layout/header.php';
?>
<h3>Todos los contactos</h3>

<section id="libros" class="container my-4">
  <div class="row g-3">
    <?php
            $libreria = new DBGestionLibreria();
            $contactos = $libreria->getContactos();

            foreach($contactos as $registro){
        ?>
        <div class="card w-75 mb-3">
          <div class="card-body">
            <h5 class="card-title">Nombre: <?= $registro['nombre']; ?></h5>
            <p class="card-text">Asunto: <?= $registro['asunto']; ?></p>
            <p class="card-text">Comentario: <?= $registro['comentario']; ?></p>
            <p class="card-text">Fecha: <?= $registro['fecha']; ?></p>
            <a href="modificar-contacto.php?id=<?= $registro['id_contacto'] ?>" class="btn btn-warning">Editar</a>
            <a onclick="return eliminar()" href="eliminar-contacto.php?id=<?= $registro['id_contacto'] ?>" class="btn btn-danger">Borrar</a>
          </div>
        </div>
    <?php } ?>
  </div>
</section>
<?php
include 'components/layout/footer.php';
?>
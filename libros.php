<?php
include 'data/conexion.php';

include 'components/layout/header.php';
?>

<?php 
$libreria = new DBGestionLibreria();
$libros_count = $libreria->countLibros();
?>
<h3>Libros</h3>

<div class="d-flex justify-content-end mb-3">
    <div class="card" style="width: 200px; margin-right: 20px;">
        <div class="card-body">
            Total de libros: <?= $libros_count ?>
        </div>
    </div>
</div>


<section id="libros" class="container my-4">
    <div class="row g-3">
        <?php
            $libros = $libreria->getLibros();

            foreach($libros as $registro){
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <?= $registro['titulo']; ?>
                    </h5>
                    <p class="card-text">
                        <?= $registro['notas']; ?>
                    </p>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <span class="card-text fw-bold">$
                        <?= $registro['precio']; ?>
                    </span>
                    <a href="#" class="btn btn-primary">Ver más</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</section>
<?php
include 'components/layout/footer.php';
?>
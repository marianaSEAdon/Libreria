<?php
include 'data/conexion.php';

include 'components/layout/header.php';
?>
<main id="main">
    <section class="hero">
        <div class="content-hero">
            <h1>Libreria</h1>
            <p>Descubre nuestra variedad de libros</p>
            <br>
            <a href="#ver" class="btn btn-primary">Ver mas</a>
        </div>
    </section>
    <section id="ver" style="padding: 80px 20px;">
        <h2>Bienvenidos a La Librería</h2>
        <p>Un espacio para conocer nuevos mundos a través de la lectura.</p>
    </section>

    <section id="carrusel" class="container my-4">
        <div class="row g-3">
            <?php
            $libreria = new DBGestionLibreria();
            $libros = $libreria->getLibrosCarrusel();

            foreach($libros as $registro){
        ?>
            <div class="ol-12 col-sm-6 col-md-4">
                <div class="card h-100 border-dark mb-3">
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

</main>

<?php
include 'components/layout/footer.php';
?>
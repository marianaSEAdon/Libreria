<?php
include 'data/conexion.php';

include 'components/layout/header.php';
?>

<?php 
$libreria = new DBGestionLibreria();
$autores_count = $libreria->countAutores();
?>
<h3>Autores</h3>

<div class="d-flex justify-content-end mb-3">
    <div class="card" style="width: 200px; margin-right: 20px;">
        <div class="card-body">
            Total de Autores: <?= $autores_count ?>
        </div>
    </div>
</div>

<section id="autores">
        <div class="container col-md-11">
            <table class="table table-striped table-hover table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellido</th>
                        <th scope="col">Telefono</th>
                        <th scope="col">Direccion</th>
                        <th scope="col">Ciudad</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Pais</th>
                        <th scope="col">Codigo postal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php
                            $autores = $libreria->getAutores();
                            foreach ($autores as $registro){
                                echo "<tr>";
                                echo "<td>{$registro['id_autor']}</td>";
                                echo "<td>{$registro['nombre']}</td>";
                                echo "<td>{$registro['apellido']}</td>";
                                echo "<td>{$registro['telefono']}</td>";
                                echo "<td>{$registro['direccion']}</td>";
                                echo "<td>{$registro['ciudad']}</td>";
                                echo "<td>{$registro['estado']}</td>";
                                echo "<td>{$registro['pais']}</td>";
                                echo "<td>{$registro['cod_postal']}</td>";
                                echo "</tr>";
                            }
                        ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</section>

<?php
include 'components/layout/footer.php';
?>
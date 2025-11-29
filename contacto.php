<?php
include 'data/conexion.php';

include 'components/layout/header.php';
?>

<section id="contact">
    <div class="contact-body">
        <form class="my-form" action="guardar_contacto.php" method="POST" novalidate>
            <h3>Contactar</h3>
            <div class="field">
                <label for="nombre">Nombre</label>
                <input name="nombre" id="nombre" type="text" required minlength="3" placeholder="Ej. Julio Adon">
            </div>
            <div class="field">
                <label for="correo">Correo</label>
                <input name="correo" id="correo" type="email" required placeholder="user@domain.com">
            </div>
            <div class="field">
                <label for="asunto">Asunto</label>
                <input name="asunto" id="asunto" type="text" required minlength="3" placeholder="Motivo del mensaje">
            </div>
            <div class="field">
                <label for="fecha">Fecha</label>
                <input name="fecha" id="fecha" type="date" required>
            </div>
            <div class="field">
                <label for="comentario">Comentario</label>
                <textarea name="comentario" id="comentario" rows="4" cols="18" required></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Send</button>
        </form>
        <div class="contact-info">
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div class="topic">Ubicacion</div>
                <p>Municipio Consuelo, San Pedro de Macorís, República Dominicana.</p>
            </div>
            <div class="info-item">
                <i class="fas fa-phone"></i>
                <div class="topic">Telefono</div>
                <p>+1 (809) 000-0000</p>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-envelope"></i>
                <div class="topic">Correo</div>
                <p>libreria@gmail.com</p>
            </div>
        </div>
    </div>
</section>

<?php
include 'components/layout/footer.php';
?>
    <main class="contenedor seccion contenido-centrado">
        <!-- Id para la creacion de la galeria con JS, para saber el titulo de la propiedad -->
        <h2 id="titulo"><?php echo $propiedad->Titulo; ?></h2>
        
        <img class="resumen-propiedad-imagen" src="imagenes/<?php echo $propiedad->Imagen; ?>" alt="imagen anuncio" loading="lazy">

        <div class="resumen-propiedad">
            <p class="anuncio__precio anuncioind">$ <?php echo number_format($propiedad->Precio, 2); ?></p>

            <ul class="anuncio__iconos anuncioind">
                <li>
                    <img src="build/imagenes/icono_wc.svg" alt="icono wc" loading="lazy">
                    <p><?php echo $propiedad->Wc; ?></p>
                </li>
                <li>
                    <img src="build/imagenes/icono_dormitorio.svg" alt="icono dormitorio" loading="lazy">
                    <p><?php echo $propiedad->Habitaciones; ?></p>
                </li>
                <li>
                    <img src="build/imagenes/icono_estacionamiento.svg" alt="icono parking" loading="lazy">
                    <p><?php echo $propiedad->Estacionamiento; ?></p>
                </li>
            </ul>

            <p class="centrar"><?php echo $propiedad->Direccion; ?></p>
            <p class="descripcion"><?php echo $propiedad->DescripcionLarga; ?></p>

            <div class="galeria" id="galeria">
                <h3>Galería</h3>
                <p>Toca para expandir.</p>

                <!-- Las imagenes se añaden con codigo JavaScript (ver app.js en src) -->
                <ul class="galeria__imagenes"></ul> <!-- 2 clases -->
            </div>
            
            <div class="boton">
                <a href="/contacto" class="boton--verde-inline boton-meinteresa">¡Me interesa!</a>
            </div>
        </div>

        <a href="/anuncios" class="boton--amarillo-inline boton-volver">&laquo; Volver</a>
    </main>
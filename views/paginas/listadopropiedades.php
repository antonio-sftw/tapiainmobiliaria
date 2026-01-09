        <div class="contenido-anuncios">
            <?php
                // Sacar de la variable cada entrada de blog individual
                // Iterando
                foreach($propiedad as $propiedadIndividual){ ?>
                    <!-- data-cy es para la fase de pruebas con cypress -->
                    <div class="anuncio" data-cy="anuncio">

                        <img src="imagenes/<?php echo $propiedadIndividual->Imagen; ?>" alt="imagen anuncio" loading="lazy">

                        <div class="anuncio__contenido">
                            <h4 class="no-margin"><?php echo $propiedadIndividual->Titulo; ?></h4>
                            <p class="anuncio__descr"><?php echo $propiedadIndividual->Descripcion; ?></p>
                            <p class="anuncio__precio no-margin">$ <?php echo number_format($propiedadIndividual->Precio, 2); ?></p>
                            <ul class="anuncio__iconos">
                                <li>
                                    <img src="build/imagenes/icono_wc.svg" alt="icono wc" loading="lazy">
                                    <p><?php echo $propiedadIndividual->Wc; ?></p>
                                </li>
                                <li>
                                    <img src="build/imagenes/icono_dormitorio.svg" alt="icono dormitorio" loading="lazy">
                                    <p><?php echo $propiedadIndividual->Habitaciones; ?></p>
                                </li>
                                <li>
                                    <img src="build/imagenes/icono_estacionamiento.svg" alt="icono parking" loading="lazy">
                                    <p><?php echo $propiedadIndividual->Estacionamiento; ?></p>
                                </li>
                            </ul>
                            <!-- ?id es para que se vaya a su pagina individual -->
                            <!-- data-cy es para la fase de pruebas con cypress -->
                            <a data-cy="enlace-propiedad" href="anuncio-propiedad?id=<?php echo $propiedadIndividual->Id; ?>" class="boton--amarillo">Ver Propiedad</a>
                        </div>
                    </div>
                <?php    
                }
                ?>    
        </div>
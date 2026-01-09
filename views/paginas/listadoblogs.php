        <section class="blog">
            <h2>Blog</h2>

            <?php
                // Sacar de la variable cada entrada de blog individual
                // Iterando
                foreach($blog as $blogIndividual){ ?>
                    <article class="blog__entrada">
                        <div class="blog__imagen">
                            <a href="entrada-de-blog?id=<?php echo $blogIndividual->Id; ?>">
                                <img src="imagenes/<?php echo $blogIndividual->Imagen; ?>" alt="imagen blog" loading="lazy">
                            </a>
                        </div>

                        <div class="blog__texto">
                            <a href="entrada-de-blog?id=<?php echo $blogIndividual->Id; ?>">
                                <h4><?php echo $blogIndividual->Titulo; ?></h4>
                                <!-- formatoFecha es una funcion para que la fecha se vea d/m/Y -->
                                <p>Fecha: <span><?php echo formatoFecha($blogIndividual->Creado); ?></span> | Escrito por: <span><?php echo $blogIndividual->Autor; ?></span></p>
                            </a>
                                <p><?php echo $blogIndividual->Descripcion; ?></p>
                        </div>
                    </article>
                <?php    
                }
                ?> 
        </section>
    <main class="contenedor seccion">
        <h2>ADMINISTRADOR</h2>
    </main>
        
    <section class="contenedor seccion">
        <h2>Entradas Actuales</h2>

        <div class="listado">
            <a href="/admin" class="boton--amarillo-inline boton-volver listado-completo">&laquo; Volver</a>
        </div>
        
        <table class="tabla">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Imagen</th>
                    <th>Autor</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php
                    // Sacar de la variable cada entrada de blog individual
                    // Iterando
                    foreach($blog as $blogIndividual){ ?>
                        <tr>
                            <td><?php echo $blogIndividual->Titulo; ?></td>
                            <td><img src="/imagenes/<?php echo $blogIndividual->Imagen; ?>" class="imagen-tabla" alt="imagen-blog" loading="lazy"></td>       
                            <td class="letra-cel"><?php echo $blogIndividual->Autor; ?></td>
                            <td class="letra-cel"><?php echo formatoFecha($blogIndividual->Creado); ?></td>
                            <td>
                                <!-- ?id= es para saber que entrada de blog especificamente con el id y $_GET -->
                                <a href="/admin/blog/actualizar?id=<?php echo $blogIndividual->Id; ?>" class="boton--amarillo botones-tabla">Actualizar</a>

                                <!-- Por alguna razon se necesita un form para eliminar -->
                                <!-- onsubmit para ejecutar una funcion de confirmar de Javascript -->
                                <!-- Este formulario se procesa en esa URL -->
                                <form method="POST" action="/admin/blog/eliminar" onsubmit="return confirmacion()">
                                    <input type="hidden" name="id" value="<?php echo $blogIndividual->Id; ?>">
                                    <input type="hidden" name="tipo" value="blog">
                                    
                                    <input type="submit" value="Eliminar" class="boton--rojo botones-tabla">
                                </form>
                            </td>
                        </tr>
                    <?php    
                    }
                    ?>
            </tbody>      
        </table>
        
    </section>
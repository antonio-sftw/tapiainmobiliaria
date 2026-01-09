    <main class="contenedor seccion">
        <h2>ADMINISTRADOR</h2>
    </main>
        
    <section class="contenedor seccion">
        <h2>Propiedades Actuales</h2>    

        <div class="listado">
            <a href="/admin" class="boton--amarillo-inline boton-volver listado-completo">&laquo; Volver</a>
        </div>

        <table class="tabla">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Imagen</th>
                    <th>Precio</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php
                    // Sacar de la variable cada propiedad individual
                    // Iterando
                    foreach($propiedad as $propiedadIndividual){ ?>
                        <tr>
                            <td><?php echo $propiedadIndividual->Titulo; ?></td>
                            <td><img src="/imagenes/<?php echo $propiedadIndividual->Imagen; ?>" class="imagen-tabla" alt="imagen-propiedad" loading="lazy"></td>
                            <td class="letra-cel">$ <?php echo number_format($propiedadIndividual->Precio, 2); ?></td>
                            <td class="letra-cel"><?php echo formatoFecha($propiedadIndividual->Creado); ?></td>
                            <td>
                                <!-- ?id= es para saber que propiedad especificamente con el id y $_GET -->
                                <a href="/admin/propiedades/actualizar?id=<?php echo $propiedadIndividual->Id; ?>" class="boton--amarillo botones-tabla">Actualizar</a>

                                <!-- Por alguna razon se necesita un form para eliminar -->
                                <!-- onsubmit para ejecutar una funcion de confirmar de Javascript -->
                                <!-- Este formulario se procesa en esa URL -->
                                <form method="POST" action="/admin/propiedades/eliminar" onsubmit="return confirmacion()">
                                    <input type="hidden" name="id" value="<?php echo $propiedadIndividual->Id; ?>">
                                    <input type="hidden" name="tipo" value="propiedad">
                                    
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
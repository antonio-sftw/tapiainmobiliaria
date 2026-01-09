    <main class="contenedor seccion">
        <h2>ADMINISTRADOR</h2>
    </main>
        
    <section class="contenedor seccion">
        <h2>Testimonios Actuales</h2>

        <div class="listado">
            <a href="/admin" class="boton--amarillo-inline boton-volver listado-completo">&laquo; Volver</a>
        </div>
        
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre Completo</th>
                    <th>Creado</th>
                    <th>Por</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php
                    // Sacar de la variable cada entrada de testimonio individual
                    // Iterando
                    foreach($testimonio as $testimonioIndividual){ ?>
                        <tr>
                            <td><?php echo $testimonioIndividual->Nombre; ?></td>     
                            <td class="letra-cel"><?php echo formatoFecha($testimonioIndividual->Creado); ?></td>
                            <td class="letra-cel"><?php echo $testimonioIndividual->Por; ?></td>
                            <td>
                                <!-- ?id= es para saber que entrada de testimonio especificamente con el id y $_GET -->
                                <a href="/admin/testimonios/actualizar?id=<?php echo $testimonioIndividual->Id; ?>" class="boton--amarillo botones-tabla">Actualizar</a>

                                <!-- Por alguna razon se necesita un form para eliminar -->
                                <!-- onsubmit para ejecutar una funcion de confirmar de Javascript -->
                                <!-- Este formulario se procesa en esa URL -->
                                <form method="POST" action="/admin/testimonios/eliminar" onsubmit="return confirmacion()">
                                    <input type="hidden" name="id" value="<?php echo $testimonioIndividual->Id; ?>">
                                    <input type="hidden" name="tipo" value="testimonio">
                                    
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
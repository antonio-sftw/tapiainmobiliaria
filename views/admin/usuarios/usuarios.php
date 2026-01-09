    <main class="contenedor seccion">
        <h2>ADMINISTRADOR</h2>
    </main>
        
    <section class="contenedor seccion">
        <h2>Usuarios Administrativos</h2>

        <div class="listado">
            <a href="/admin" class="boton--amarillo-inline boton-volver listado-completo">&laquo; Volver</a>
        </div>
        
        <table class="tabla">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <!-- Mostrar el primer registro sin acciones (admin) -->
                <tr>
                    <td><?php echo $usuario[0]->User; ?></td>
                    <td class="letra-cel"><?php echo formatoFecha($usuario[0]->Creado); ?></td>
                    <td class="sin-acciones letra-cel">SIN ACCIONES</td>
                </tr>
                <?php
                    // Sacar de la variable cada usuario individual
                    // Iterando
                    foreach($usuario as $usuarioIndividual){
                        if($usuarioIndividual->Id == 1) continue; // para ignorar el primer registro (admin) ?>
                        <tr>
                            <td><?php echo $usuarioIndividual->User; ?></td>
                            <td class="letra-cel"><?php echo formatoFecha($usuarioIndividual->Creado); ?></td>
                            <td>
                                <!-- ?id= es para saber que usuario especificamente con el id y $_GET -->
                                <a href="/admin/usuarios/verificacion-actualizar?id=<?php echo $usuarioIndividual->Id; ?>" class="boton--amarillo-inline botones-tabla usuarios">Actualizar</a>

                                <a href="/admin/usuarios/eliminar?id=<?php echo $usuarioIndividual->Id; ?>" class="boton--rojo-inline botones-tabla usuarios">Eliminar</a>
                            </td>
                        </tr>
                    <?php    
                    }
                    ?>
            </tbody>      
        </table>
        
    </section>
    <main class="contenedor seccion">
        <h2>ADMINISTRADOR</h2>
    </main>
        
    <section class="contenedor seccion">
        <h2>Vendedores Activos</h2>

        <div class="listado">
            <a href="/admin" class="boton--amarillo-inline boton-volver listado-completo">&laquo; Volver</a>
        </div>
        
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Telefono</th>
                    <th>Edad</th>
                    <th>Género</th>
                    <th>P.A. *</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php
                    // Sacar de la variable cada vendedor individual
                    // Iterando
                    foreach($vendedor as $vendedorIndividual){ ?>
                        <tr>
                            <td><?php echo $vendedorIndividual->Nombre . " " . $vendedorIndividual->ApellidoP; ?></td>
                            <td class="letra-cel"><?php echo $vendedorIndividual->Telefono; ?></td>
                            <td class="letra-cel"><?php echo $vendedorIndividual->Edad; ?></td>
                            <td class="letra-cel"><?php echo $vendedorIndividual->Genero; ?></td>

                            <?php
                            // PARA MOSTRAR CUANTAS PROPIEDADES ASIGNADAS TIENE CADA VENDEDOR
                            $query = "SELECT COUNT(*) AS cantidad FROM propiedades WHERE VendedorId = $vendedorIndividual->Id";
                            // $resultado = $db->query($query);
                            // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
                            $stmt = $db->prepare($query);
                            $stmt->execute();
                            $resultado = $stmt->get_result();
                            while($registro = $resultado->fetch_assoc()){ ?>
                                <td class="letra-cel"><?php echo $registro['cantidad']; ?></td>
                            <?php
                            }
                            $stmt->close();
                            ?>

                            <td>
                                <!-- ?id= es para saber que vendedor especificamente con el id y $_GET -->
                                <a href="/admin/vendedores/actualizar?id=<?php echo $vendedorIndividual->Id; ?>" class="boton--amarillo botones-tabla">Actualizar</a>

                                <!-- Por alguna razon se necesita un form para eliminar -->
                                <!-- onsubmit para ejecutar una funcion de confirmar de Javascript -->
                                <!-- Este formulario se procesa en esa URL -->
                                <form method="POST" action="/admin/vendedores/eliminar" onsubmit="return confirmacion()">
                                    <input type="hidden" name="id" value="<?php echo $vendedorIndividual->Id; ?>">
                                    <input type="hidden" name="tipo" value="vendedor">
                                    
                                    <input type="submit" value="Eliminar" class="boton--rojo botones-tabla">
                                </form>
                            </td>
                        </tr>
                    <?php    
                    }
                    ?>
            </tbody>      
        </table>

        <p class="significado significado--vendedores">* Cantidad de propiedades asignadas</p>
        
    </section>
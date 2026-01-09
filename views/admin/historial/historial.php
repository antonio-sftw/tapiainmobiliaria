    <main class="contenedor seccion">
        <h2>ADMINISTRADOR</h2>
    </main>
        
    <section class="contenedor seccion">
        <h2>Historial de Acciones</h2>

        <div class="botones-historial">
            <a href="/admin" class="boton--amarillo-inline boton-volver boton-historial">&laquo; Volver</a>

            <!-- Por alguna razon se necesita un form para eliminar -->
            <!-- onsubmit para ejecutar una funcion de confirmar de Javascript -->
            <!-- Este formulario se procesa en esa URL -->
            <!-- Operador ternario para agregar la clase hidden dependiendo si hay registros de historial de la fecha seleccionada -->
            <form method="POST" action="/admin/historial/eliminar" onsubmit="return confirmacion()" class="<?php echo (empty($historial)) ? "hidden" : ""; ?>">
                <input type="hidden" name="tipo" value="historial">
                                        
                <input type="submit" value="Eliminar Historial" class="boton--rojo-inline botones-tabla boton-historial">
            </form>
        </div>

        <div class="seccion">
            <form method="POST">
                <div class="centrar">
                    <label class="widget-buscar__label" for="fecha">Buscar por Fecha:</label>
                    <input class="widget-buscar__input" type="date" id="fecha" name="fecha" value="<?php echo sanit("$fecha"); ?>" required>
                </div>

                <div class="boton-buscar">
                    <input type="submit" value="Buscar" class="boton--verde-inline botones-tabla boton-historial">
                </div>
            </form>
        </div>

        <?php
            if(empty($historial)){ ?>
                <h5>No hay registros en esa fecha, seleccione otra</h3>
            <?php  
            }else{ ?>
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Acción</th>
                            <th>Fecha y Hora</th>
                            <th>Ver</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            // Sacar de la variable cada historial individual
                            // Iterando
                            // vardump($historial);

                            // Contador para asignar id unico a cada historial individual
                            $i = 1;

                            foreach($historial as $historialIndividual){ ?>
                                <tr>
                                    <td><?php echo $historialIndividual->User; ?></td>
                                    <td><?php echo $historialIndividual->Accion; ?></td>
                                    <td class="letra-cel"><?php echo formatoFecha($historialIndividual->Fecha) . " | " . $historialIndividual->Hora; ?></td>
                                    <td>
                                        <!-- Se asigna un id al parrafo y boton de acuerdo al contador -->

                                        <!-- operacion es una clase para que el elemento sea hidden -->
                                        <!-- Se asigna el valor a un parrafo para poder pasar de PHP a JS -->
                                        <p class="operacion" id="des<?php echo $i; ?>"><?php echo $historialIndividual->Descripcion; ?></p>

                                        <button type="button" id="bot<?php echo $i; ?>" value="Detalles" class="boton--amarillo-inline botones-tabla">Detalles</button>

                                        <!-- El detalle de cada accion se despliega con JS con la funcion mostrarDescripcion en app.js -->

                                    </td>
                                </tr>
                            <?php   
                                // Incremento al contador
                                $i++; 
                            }
                            ?>
                            <!-- operacion es una clase para que el elemento sea hidden -->
                            <!-- Se asigna el valor a un parrafo para poder pasar de PHP a JS -->
                            <p class="operacion" id="contador"><?php echo $i; ?></p>
                    </tbody>      
                </table>
            <?php    
            }
            ?>
    </section>
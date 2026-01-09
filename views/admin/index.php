    <main class="contenedor seccion">
        <h2>ADMINISTRADOR</h2>
        <h3 class="no-margin">Sesión de : <?php echo $autenticar['nombreusuario']; ?></h3>
        <p class="significado centrar">La sesión caduca automáticamente después de 15 minutos, por seguridad, si no realizarás más acciones cierra sesíon manualmente</p>

        <div class="contenedor-alerta"></div>

        <?php
            // Si una operacion se realizo con exito, se lo muestra al usuario
            // Dependiendo del valor de resultado, es el mensaje que muestra
            if(isset($operacion)){ ?>
                <!-- Se asigna el valor a un parrafo para poder pasar de PHP a JS -->
                <p class="operacion"><?php echo $operacion; ?></p>

                <!-- script para mostrar el mensaje de alerta de operacion -->
                <script>
                    // Variable que es igual al parrafo donde se guardo el numero de operacion
                    const operacion = document.querySelector('.operacion');
                    // Se manda a llamar la funcion y se le pasa el parametro
                    mostrarOperacion(operacion.innerText);

                    // Funcion para mostrar la alerta
                    function mostrarOperacion(operacion){
                        // Variable que es igual al div html donde se va a insertar la alerta
                        const contenedorAlerta = document.querySelector('.contenedor-alerta');

                        const alerta = document.createElement('P');
                        
                        // Switch para escoger el caso
                        switch(operacion){
                            case '1':
                                alerta.textContent = "Propiedad creada exitosamente!";
                                alerta.classList.add('alerta', 'exito');
                                break;
                            case '2':
                                alerta.textContent = "Propiedad actualizada exitosamente!";
                                alerta.classList.add('alerta', 'actualizado');
                                break;
                            case '3':
                                alerta.textContent = "Propiedad eliminada";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '4':
                                alerta.textContent = "Entrada de blog creada exitosamente!";
                                alerta.classList.add('alerta', 'exito');
                                break;
                            case '5':
                                alerta.textContent = "Entrada de blog actualizada exitosamente!";
                                alerta.classList.add('alerta', 'actualizado');
                                break;
                            case '6':
                                alerta.textContent = "Entrada de blog eliminada";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '7':
                                alerta.textContent = "Vendedor creado exitosamente!";
                                alerta.classList.add('alerta', 'exito');
                                break;
                            case '8':
                                alerta.textContent = "Vendedor actualizado exitosamente!";
                                alerta.classList.add('alerta', 'actualizado');
                                break;
                            case '9':
                                alerta.textContent = "Vendedor eliminado";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '10':
                                alerta.textContent = "Usuario creado exitosamente!";
                                alerta.classList.add('alerta', 'exito');
                                break;
                            case '11':
                                alerta.textContent = "Usuario actualizado exitosamente!";
                                alerta.classList.add('alerta', 'actualizado');
                                break;
                            case '12':
                                alerta.textContent = "Usuario eliminado";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '13':
                                alerta.textContent = "Error";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '14':
                                alerta.textContent = "Error: el vendedor no puede ser eliminado porque tiene propiedades asignadas, reasigne y vuelva a intentar";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '15':
                                alerta.textContent = "Error: No hay vendedores activos, no es posible crear una nueva propiedad";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '16':
                                alerta.textContent = "Error: No hay vendedores activos, no es posible actualizar la propiedad";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '17':
                                alerta.textContent = "Historial eliminado";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                            case '18':
                                alerta.textContent = "Testimonio creado exitosamente!";
                                alerta.classList.add('alerta', 'exito');
                                break;
                            case '19':
                                alerta.textContent = "Testimonio actualizado exitosamente!";
                                alerta.classList.add('alerta', 'actualizado');
                                break;
                            case '20':
                                alerta.textContent = "Testimonio eliminado";
                                alerta.classList.add('alerta', 'eliminado');
                                break;
                        }

                        // Se agrega la alerta al div
                        contenedorAlerta.appendChild(alerta);
                        setTimeout( () => { // funcion para que el parrafo desaparezca despues de 5 segundos
                            alerta.remove();
                        }, 5000);
                    }
                </script>
            <?php   
            }
            ?>

        <div class="admin">
            <a href="/logout" class="boton--rojofuerte-inline boton-admin">Cerrar Sesión</a>
        </div>
        <div class="admin seccion">
            <a href="/admin/propiedades/crear" class="boton--verde-inline boton-admin">Nueva Propiedad</a>
            <a href="/admin/testimonios/crear" class="boton--verde-inline boton-admin">Nuevo Testimonio</a>
            <a href="/admin/vendedores/crear" class="boton--verde-inline boton-admin">Nuevo Vendedor</a>
        </div>
        <div class="admin seccion">
            <a href="/admin/blog/crear" class="boton--verde-inline boton-admin">Nueva Entrada de Blog</a>
        </div>
        <div class="admin">
            <a href="/admin/usuarios/crear" class="boton--amarillo-inline boton-admin">Nuevo Usuario Administrativo</a>
        </div>
    </main>

    <hr>

    <section class="contenedor seccion">
        <h2>Propiedades Actuales</h2>    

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

        <div class="boton-ver-todas">
            <a href="/admin/propiedades" class="boton--verde-inline verde--admin">Ver Propiedades &raquo;</a>
        </div>

    </section>

    <hr>

    <section class="contenedor seccion">
        <h2>Entradas de Blog Actuales</h2>
        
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

        <div class="boton-ver-todas">
            <a href="/admin/entradas-de-blog" class="boton--verde-inline verde--admin">Ver Entradas de Blog &raquo;</a>
        </div>

    </section>

    <hr>

    <section class="contenedor seccion">
        <h2>Testimonios Actuales</h2>
        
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
                    // Sacar de la variable cada testimonio individual
                    // Iterando
                    foreach($testimonio as $testimonioIndividual){ ?>
                        <tr>
                        <td><?php echo $testimonioIndividual->Nombre; ?></td>     
                            <td class="letra-cel"><?php echo formatoFecha($testimonioIndividual->Creado); ?></td>
                            <td class="letra-cel"><?php echo $testimonioIndividual->Por; ?></td>
                            <td>
                                <!-- ?id= es para saber que testimonio especificamente con el id y $_GET -->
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

        <div class="boton-ver-todas">
            <a href="/admin/testimonios" class="boton--verde-inline verde--admin">Ver Testimonios &raquo;</a>
        </div>

    </section>

    <hr>

    <section class="contenedor seccion">
        <h2>Vendedores Activos</h2>
        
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

        <div class="boton-ver-todas">
            <a href="/admin/vendedores" class="boton--verde-inline verde--admin">Ver Vendedores &raquo;</a>
        </div>
        
    </section>

    <hr>

    <section class="contenedor seccion">
        <h2>Usuarios Administrativos</h2>
        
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

        <div class="boton-ver-todas">
            <a href="/admin/usuarios" class="boton--verde-inline verde--admin">Ver Usuarios &raquo;</a>
        </div>

    </section>

    <hr>

    <section class="contenedor seccion">
        <h2>Historial de Acciones</h2>
        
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

        <div class="boton-ver-todas">
            <a href="/admin/historial" class="boton--verde-inline verde--admin">Ver Historial &raquo;</a>
        </div>
        
    </section>
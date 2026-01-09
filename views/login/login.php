    <main class="contenedor seccion contenido-centrado-login">
        <h2>Iniciar Sesión</h2>

        <?php
            // Si hubo errores al llenar el fomulario, se los muestra al usuario
            // recorre el arreglo errores para sacar cada error individual y almacenarlo en la variable
            foreach($errores as $errorIndividual){ ?>
                <div class="alerta error">
                    <?php echo $errorIndividual; ?>
                </div>
            <?php    
            }
            ?>

        <div class="contenedor-alerta"></div>
        
        <?php
            // Es para la primera vez que se entra a la pagina de login o si no se envio el formulario de restablecer, por defecto el controlador la pasa como null
            // Desplegar es una variable para ya no mostrar el aviso de sent cuando se envie el formulario y tenga errores despues de restablecer
            // Si se envio el formulario (es diferente de null)...
            if($sent && $desplegar === true){ ?>
                <!-- Se asigna el valor a un parrafo para poder pasar de PHP a JS -->
                <p class="operacion"><?php echo $sent; ?></p>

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
                            case 'true':
                                alerta.textContent = "¡Tu nueva contraseña ha sido enviada a tu correo!";
                                alerta.classList.add('alerta', 'exito', 'alerta-restablecer');
                                break;
                            case 'false':
                                alerta.textContent = "Ha ocurrido un error, intente nuevamente";
                                alerta.classList.add('alerta', 'error', 'alerta-restablecer');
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

        <!-- POST enviar a servidor GET recibir y se ve en la url -->
        <form class="formulario" method="POST">
            <fieldset>
                <legend>Credenciales</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="usuario">Usuario:</label>
                    <!-- REQUIRED es una validacion simple de html5 por campo vacio -->
                    <input type="text" placeholder="Usuario" id="usuario" name="usuario" autofocus required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="password">Contraseña:</label>
                    <input type="password" placeholder="Contraseña" id="password" name="password" required>
                </div>

                <div class="restablecer">
                    <a href="/restablecer" class="restablecer__enlace">¿Olvidaste tu contraseña?</a>
                </div>
            </fieldset>

            <div class="boton">
                <input type="submit" value="Ingresar" class="boton--verde-inline boton-formulario">
            </div>
        </form>
    </main>
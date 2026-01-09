    <main class="contenedor seccion contenido-centrado">
        <h2>Contacto</h2>

        <div class="contenedor-alerta"></div>

        <?php
            // Es para la primera vez que se entra a la pagina de contacto o si no se envio el formulario, por defecto el controlador la pasa como null
            // Si se envio el formulario (es diferente de null)...
            if($sent){ ?>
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
                                alerta.textContent = "¡Datos enviados!";
                                alerta.classList.add('alerta', 'exito');
                                break;
                            case 'false':
                                alerta.textContent = "Ha ocurrido un error, intente nuevamente";
                                alerta.classList.add('alerta', 'error');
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

        <picture class="contenido-centrado" style="margin: 0 auto;">
            <source srcset="build/imagenes/contacto.webp" type="image/webp" loading="lazy">
            <img src="build/imagenes/contacto.jpg" alt="imagen contacto" loading="lazy">
        </picture>

        <h5 class="banner1">¿Quieres vender tu casa o te interesa alguna de nuestro catálogo?</h5>
        <h5 class="banner2">Llena el formulario de contacto y un asesor te ayudará a la brevedad</h5>

        <!-- POST enviar a servidor GET recibir y se ve en la url -->
        <form class="formulario" method="POST">
            <fieldset>
                <legend>Información Personal</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="nombreapellido">Nombre y Apellido: <span class="asterisco">*</span></label>
                    <input type="text" placeholder="8 caracteres min." id="nombreapellido" name="nombreapellido" required>
                </div>

                <div class="uno"></div> <!-- PARA MENSAJE DE ERROR EN JS -->

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="email">Email: <span class="asterisco">*</span></label>
                    <input type="email" placeholder="Email" id="email" name="email" required>
                </div>

                <div class="dos"></div> <!-- PARA MENSAJE DE ERROR EN JS -->

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="mensaje">Mensaje: <span class="asterisco">*</span></label>
                    <textarea id="mensaje" name="mensaje" placeholder="15 caracteres min." required></textarea>
                </div>

                <div class="cuatro"></div> <!-- PARA MENSAJE DE ERROR EN JS -->
            </fieldset>

            <fieldset>
                <legend>Información sobre Propiedad</legend>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="opcion">¿Qué desea realizar? <span class="asterisco">*</span></label>
                    <select name="opcion" id="opcion" required>
                        <option disabled selected value="">-- Seleccione --</option>
                        <option value="Vender">Vender</option>
                        <option value="Comprar">Comprar</option>
                    </select>
                </div>

                <div class="cinco"></div> <!-- PARA MENSAJE DE ERROR EN JS -->

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="cantidad">Precio | Presupuesto:</label>
                    <input class="formulario__campo" type="number" placeholder="(Opcional) MXN $" id="cantidad" name="cantidad" min="0">
                </div>
            </fieldset>

            <fieldset>
                <legend>Contacto</legend>
                <p>¿Cómo desea que nuestro asesor se comunique con usted? <span class="asterisco">*</span></p>

                <div class="campo-especifico"> 
                    <div class="forma-radiobuttons">
                        <label class="campo-especifico__label" for="contacto-telefono">Teléfono</label>
                        <input type="radio" name="contacto" value="Telefono" id="contacto-telefono" required>

                        <label class="campo-especifico__label" for="contacto-email">Email</label>
                        <input type="radio" name="contacto" value="Email" id="contacto-email">
                    </div>
                </div>

                <!-- Los inputs de datos del telefono se añaden con codigo JavaScript (ver app.js en src) -->
                <div id="metodotel"></div>

            </fieldset>

            <p class="significado-contacto">* Campos obligatorios</p>

            <div class="boton">
                <input type="submit" value="Enviar" class="boton--verde-inline boton-formulario">
            </div>
        </form>
    </main>
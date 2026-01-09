    <main class="contenedor seccion contenido-centrado-login">
        <h2>Verificar Identidad</h2>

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

        <!-- POST enviar a servidor GET recibir y se ve en la url -->
        <!-- onsubmit para ejecutar una funcion de confirmar de Javascript -->
        <form class="formulario" method="POST" onsubmit="return confirmacion()" >
        <fieldset>
                <legend>Credenciales</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="usuario">Usuario:</label>
                    <input type="text" placeholder="Usuario" id="usuario" name="usuario" value="<?php echo $usuario->User; ?>" disabled>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="password">Contraseña:</label>
                    <!-- REQUIRED es una validacion simple de html5 por campo vacio -->
                    <input type="password" placeholder="Contraseña" id="password" name="password" autofocus required>
                </div>
            </fieldset>

            <div class="boton">
                <input type="submit" value="Verificar y Eliminar" class="boton--rojo-inline boton-formulario">
            </div>
        </form>

        <a href="/admin" class="boton--amarillo-inline boton-volver">&laquo; Volver</a>
    </main>
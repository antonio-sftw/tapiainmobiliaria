    <main class="contenedor seccion contenido-centrado-login">
        <h2>Restablecer Contraseña</h2>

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
        <!-- El formulario esta en un template para no tener tanto desmadre aqui -->
        <form class="formulario" method="POST" onsubmit="return confirmacion()">
           
            <?php require "formulario.php"; ?>

            <div class="boton">
                <input type="submit" value="Enviar" class="boton--verde-inline boton-formulario">
            </div>
        </form>

        <a href="/login" class="boton--amarillo-inline boton-volver">&laquo; Volver</a>
    </main>
    <main class="contenedor seccion contenido-centrado-login">
        <h2>ACTUALIZAR USUARIO</h2>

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
        <form class="formulario" method="POST">
            
            <?php require "formulario.php"; ?>

            <div class="boton">
                <input type="submit" value="Actualizar Usuario" class="boton--verde-inline boton-formulario">
            </div>
        </form>
        <!-- va al archivo para quitar el privilegio de actualizar y de ahi al index de admin -->
        <a href="/admin/usuarios/quitar-privilegio" class="boton--amarillo-inline boton-volver">&laquo; Volver</a>
    </main>
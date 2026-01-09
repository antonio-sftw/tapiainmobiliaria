    <main class="contenedor seccion contenido-centrado">
        <h2>ACTUALIZAR ENTRADA DE BLOG</h2>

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
        <!-- enctype para leer archivos (imagenes, pdfs etc)  -->
        <!-- El formulario esta en un template para no tener tanto desmadre aqui -->
        <form class="formulario" method="POST" enctype="multipart/form-data">
            
            <?php require "formulario.php"; ?>

            <div class="boton">
                <input type="submit" value="Actualizar Entrada de Blog" class="boton--verde-inline boton-formulario">
            </div>
        </form>

        <a href="/admin" class="boton--amarillo-inline boton-volver">&laquo; Volver</a>
    </main>
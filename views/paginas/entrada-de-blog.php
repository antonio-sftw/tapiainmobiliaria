    <main class="contenedor seccion contenido-centrado">
        <h2><?php echo $blog->Titulo; ?></h2>

        <img class="entradaind-imagen" src="imagenes/<?php echo $blog->Imagen; ?>" alt="imagen blog" loading="lazy">

        <div class="entradaind"><!-- formatoFecha es una funcion para que la fecha se vea d/m/Y -->
            <p class="fecha">Fecha: <span><?php echo formatoFecha($blog->Creado); ?></span> | Escrito por: <span><?php echo $blog->Autor; ?></span></p>
            <p><?php echo $blog->Contenido; ?></p>
        </div>

        <a href="/blog" class="boton--amarillo-inline boton-volver">&laquo; Volver</a>
    </main>
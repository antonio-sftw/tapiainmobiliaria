<?php
    // Variable booleana para que se agregue la clase inicio solo en la pagina de inicio
    $inicio = $inicio ?? false; // ?? si no se pasa la variable del controlador, por defecto es false
?>

<!-- PAGINA MAESTRA, PRINCIPAL, SOLO EL CONTENIDO ES DIFERENTE EN CADA PAGINA -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tapia Inmobiliaria&reg; | Casas y Departamentos</title>
    <meta name="description" content="El hogar de tus sueños está aqui, al alcance de un click">
    <meta name="keywords" content="inmobiliaria, bienes raices, casa, departamento"> 
    <meta name = "author" content = "Antonio Tapia">
    <link  rel="icon"   href="../../build/imagenes/favicon.png" type="png"> <!-- miniatura en la pestaña -->
    <!-- ETIQUETAS PARA REDES SOCIALES -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Tapia Inmobiliaria&reg; | Casas y Departamentos">
    <meta property="og:description" content="El hogar de tus sueños está aqui, al alcance de un click">
    <meta property="og:url" content="https://tapia-inmobiliaria.com">
    <meta property="og:site_name" content="Tapia Inmobiliaria">
    <meta property="og:image" content="https://i.postimg.cc/zBWK6sn0/logo.jpg">
    <meta property="og:image:secure_url" content="https://i.postimg.cc/zBWK6sn0/logo.jpg">
    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="300">
    <meta property="og:image:alt" content="logo">
    <meta property="og:image:type" content="image/jpg">
    <!-- PRELOAD -->
    <link rel="preload" href="../../build/css/app.css" as="style">
    <link rel="stylesheet" href="../../build/css/app.css">
</head>

<body>
    <!-- La linea php es para agregar o no la clase 'inicio' al header -->
    <!-- operador ternario, se compara lo que esta entre parentesis como un if: si la variable inicio es true, agrega la clase, caso contrario un string vacio -->
    <header class="header <?php echo ($inicio) ? 'inicio' : ''; ?>">
        <div class="contenedor">
            <div class="barra"> <!-- BLOQUE BARRA -->
                <a class="logo" href="/"> <!-- BLOQUE LOGO -->
                    <h1 class="logo__nombre no-margin">Tapia<span class="logo__nombre--negrita">Inmobiliaria</span></h1>
                </a> <!-- FIN BLOQUE LOGO -->

                <div class="menu-celulares">
                    <img src="../../build/imagenes/barras.svg" alt="menu desplegable">
                </div>

                <nav class="navegacion-ini"> <!-- BLOQUE NAVEGACION -->
                    <img class="dark-mode-boton" src="../../build/imagenes/dark-mode.svg" alt="dark mode">
                    <a class="navegacion__enlace" href="/nosotros">Nosotros</a>
                    <a class="navegacion__enlace" href="/anuncios">Anuncios</a>
                    <a class="navegacion__enlace" href="/blog">Blog</a>
                    <a class="navegacion__enlace" href="/contacto">Contacto</a>
                </nav> <!-- FIN BLOQUE NAVEGACION -->
            </div> <!-- FIN BLOQUE BARRA -->

            <!-- Nuevamente, si la variable inicio es true, se genera el siguiente codigo html-->
            <!-- data-cy es para la fase de pruebas con cypress -->
            <?php
                if($inicio){
                    echo '<h2 class="contenido-header" data-cy="banner">Casas y Departamentos Exclusivos en la Región</h2>';
                }
                ?>
        </div>
    </header>

    <?php echo $contenido; // el contenido es diferente de cada pagina, esta variable se llena en Router ?>

    <footer class="footer seccion"> 
        <div class="contenedor contenido-footer">
            <nav class="navegacion"> <!-- BLOQUE NAVEGACION -->
                <a class="navegacion__enlace" href="/nosotros">Nosotros</a>
                <a class="navegacion__enlace" href="/anuncios">Anuncios</a>
                <a class="navegacion__enlace" href="/blog">Blog</a>
                <a class="navegacion__enlace" href="/contacto">Contacto</a>
            </nav> <!-- FIN BLOQUE NAVEGACION -->
        </div>

        <div class="contenido-footer-legal">
            <a class="navegacion__enlace legal" href="/aviso-legal">Aviso Legal</a>
            <a class="navegacion__enlace legal" href="/privacidad">Política de Privacidad</a>
        </div>

        <?php
            $fecha = date('Y'); // actualizar el año automaticamente
        ?>

        <p class="copyright">Tapia Inmobiliaria &reg; | Todos los derechos reservados <?php echo $fecha; ?> &copy;</p>
    </footer>

    <!--ENLACE AL CODIGO JS-->
    <script src="../../build/js/bundle.js"></script>
</body>
</html>
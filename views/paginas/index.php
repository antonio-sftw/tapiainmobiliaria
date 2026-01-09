    <main class="contenedor seccion">
        <!-- data-cy es para la fase de pruebas con cypress -->
        <h2 data-cy="quienessomos">¿Quiénes Somos?</h2>

        <?php 
            // Esta en un template 
            // constante definida en app.php
            include TEMPLATES_URL . "/iconos-nosotros.php"; // agrega los iconos naranjas
        ?>
    </main>
    
    <section class="contenedor seccion">
        <!-- data-cy es para la fase de pruebas con cypress -->
        <h2 data-cy="casasydepas">Casas y Departamentos en Venta</h2>

        <?php 
            include "listadopropiedades.php"; // agrega las casas y depas en venta
        ?>
        
        <div class="boton-ver-todas">
            <a href="anuncios" class="boton--verde-inline">Ver Todas &raquo;</a>
        </div>
    </section>

    <section class="imagen-contacto seccion">
        <h2>Encuentra el hogar de tus sueños</h2>
        <h5>Llena el formulario de contacto y un asesor te ayudará a la brevedad</h5>
        <a href="contacto" class="boton--amarillo-inline">Contáctanos</a>
    </section>

    <div class="contenedor seccion blog-testim">
        
        <?php 
            include "listadoblogs.php"; // agrega las entradas de blog
        ?>

        <section class="testimonios">
            <h2>Testimonios</h2>

            <?php 
                include "listadotestimonios.php"; // agrega el terstimonio
            ?>
        </section>

    </div>

    <section class="contenedor seccion">
        <h2>Síguenos</h2>

        <div class="logonosotros">
            <img src="build/imagenes/logo.png" alt="logo" loading="lazy">
        </div>
        
        <div class="iconosnosotros"> <!-- BLOQUE ICONOS -->
            <div class="icono-individualnosotros"> <!-- BLOQUE ICONO-INDIVIDUAL -->
                <a href="https://es-la.facebook.com/" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-facebook" width="54" height="54" viewBox="0 0 24 24" stroke-width="1.5" stroke="#E08709" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" />
                    </svg>
                </a>
            </div> <!-- FIN BLOQUE ICONO-INDIVIDUAL -->

            <div class="icono-individualnosotros"> <!-- BLOQUE ICONO-INDIVIDUAL -->
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-instagram" width="54" height="54" viewBox="0 0 24 24" stroke-width="1.5" stroke="#E08709" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <rect x="4" y="4" width="16" height="16" rx="4" />
                        <circle cx="12" cy="12" r="3" />
                        <line x1="16.5" y1="7.5" x2="16.5" y2="7.501" />
                    </svg>
                </a>
            </div> <!-- FIN BLOQUE ICONO-INDIVIDUAL -->

            <div class="icono-individualnosotros"> <!-- BLOQUE ICONO-INDIVIDUAL -->
                <a href="https://twitter.com/?lang=es" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brand-twitter" width="54" height="54" viewBox="0 0 24 24" stroke-width="1.5" stroke="#E08709" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M22 4.01c-1 .49 -1.98 .689 -3 .99c-1.121 -1.265 -2.783 -1.335 -4.38 -.737s-2.643 2.06 -2.62 3.737v1c-3.245 .083 -6.135 -1.395 -8 -4c0 0 -4.182 7.433 4 11c-1.872 1.247 -3.739 2.088 -6 2c3.308 1.803 6.913 2.423 10.034 1.517c3.58 -1.04 6.522 -3.723 7.651 -7.742a13.84 13.84 0 0 0 .497 -3.753c-.002 -.249 1.51 -2.772 1.818 -4.013z" />
                    </svg>
                </a>
            </div> <!-- FIN BLOQUE ICONO-INDIVIDUAL -->
        </div> <!-- FIN BLOQUE ICONOS -->
    </section>
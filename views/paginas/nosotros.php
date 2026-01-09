    <main class="contenedor seccion">
        <h2>¿Quiénes Somos?</h2>

        <div class="nosotros">
            <div class="nosotros__imagen">
                <picture>
                    <source srcset="build/imagenes/nosotros.webp" type="image/webp" loading="lazy">
                    <img src="build/imagenes/nosotros.jpg" alt="imagen nosotros" loading="lazy">
                </picture>
            </div>
    
            <div class="nosotros__texto">
                <p class="resaltar">Profesionalismo | Ambición | Preparación</p>
                <p>Somos una empresa 100% mexicana dedicada a la compra-venta de bienes raíces operando en el municipio de Tula de Allende, Hgo. y alrededores. Contamos con una amplia preparación, experiencia y el deseo de ayudar y asesorar al público que está en busca de su nuevo hogar.
                </p>
                <p>Nuestro equipo brindará un servicio auténtico y de calidad, de igual manera, garantizará la satisfacción plena de nuestros clientes.
                </p>
            </div>
        </div>

        <section class="testimonios contenido-centrado">
            <h2>Testimonios</h2>

            <?php 
                include "listadotestimonios.php"; // agrega el terstimonio
            ?>
        </section>

        <h2>Más Sobre Nosotros</h2>

        <?php
            // Esta en un template 
            // constante definida en app.php
            include TEMPLATES_URL . "/iconos-nosotros.php"; // agrega los iconos naranjas
        ?>
    </main>
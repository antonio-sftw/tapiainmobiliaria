            <?php
                // Variable para saber si se esta en la pagina principal o en nosotros
                $url = $_SERVER['REQUEST_URI'];
                // vardump($url);

                // Sacar de la variable cada testimonio
                // Iterando
                foreach($testimonio as $testimonioIndividual){ ?>
                    <!-- Operador ternario para colocar la clase nosotrs si se esra en la pagina nosotros -->
                    <div class="testimonio <?php echo ($url === '/nosotros') ? 'nosotrs' : ''; ?>">
                        <blockquote>
                            <?php echo $testimonioIndividual->Testimonio; ?>
                        </blockquote>
                        <p class="no-margin">- <?php echo $testimonioIndividual->Nombre; ?></p>
                        <p class="no-margin"><?php echo formatoFecha($testimonioIndividual->Creado); ?></p>
                        
                    </div>
                <?php    
                }
                ?>
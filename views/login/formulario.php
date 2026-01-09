            <fieldset>
                <legend>Credenciales</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="email">Email:</label>

                    <p class="significado-restablecer">Ingresa el email que registraste al crear tu usuario:</p>

                    <input type="email" placeholder="Email" id="email" name="email" value="<?php echo sanit($email) ?>" required autofocus>
                    <!-- "name" es el nombre de la llave de lo que se está enviando -->
                    <!-- "value" para no perder campos llenados cada que haya un error -->
                    <!-- sanit es una funcion de funciones.php para neutralizar entradas maliciosas -->
                </div>
                
            </fieldset>
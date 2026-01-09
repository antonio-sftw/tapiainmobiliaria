            <p class="significado centrar">Todos los campos son obligatorios</p>
            
            <fieldset>
                <legend>Credenciales</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="usuario">Nombre de Usuario:</label>
                    <input type="text" placeholder="5 caracteres min." id="usuario" name="usuario" value="<?php echo sanit($usuario->User); ?>" <?php echo isset($id) ? '' : 'autofocus'; ?> required>
                    <!-- "name" es el nombre de la llave de lo que se está enviando -->
                    <!-- "value" para no perder campos llenados cada que haya un error -->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el autofocus -->
                    <!-- sanit es una funcion de funciones.php para neutralizar entradas maliciosas -->
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="email">Email:</label>
                    <input type="email" placeholder="Email" id="email" name="email" value="<?php echo sanit($usuario->Email) ?>" required>
                </div>
                
                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="password">Contraseña:</label>
                    <input type="password" placeholder="5 caracteres min." id="password" name="password" value="<?php echo isset($id) ? sanit($contrasena) : sanit($usuario->Password) ?>" required>
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner el valor del box de la pagina crear o el de actualizar-->
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="repassword">Confirmar Contraseña:</label>
                    <input type="password" id="repassword" name="repassword" value="<?php echo sanit($repassword) ?>" required>
                </div>
            </fieldset>
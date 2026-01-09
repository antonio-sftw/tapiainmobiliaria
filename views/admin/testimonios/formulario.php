            <p class="significado centrar">Todos los campos son obligatorios</p>

            <fieldset>
                <legend>Escribir Testimonio</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="nombre">Nombre Completo:</label>
                    <input type="text" placeholder="Nombre Completo (8 caracteres min.)" id="nombre" name="nombre" value="<?php echo sanit($testimonio->Nombre); ?>" <?php echo isset($id) ? '' : 'autofocus'; ?> required>
                    <!-- "name" es el nombre de la llave de lo que se está enviando -->
                    <!-- "value" para no perder campos llenados cada que haya un error -->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el autofocus -->
                    <!-- sanit es una funcion de funciones.php para neutralizar entradas maliciosas -->
                </div>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="testimonio">Testimonio:</label>
                    <textarea id="testimonio" name="testimonio" placeholder="40 caracteres min." required><?php echo sanit($testimonio->Testimonio); ?></textarea>
                </div>
            </fieldset>
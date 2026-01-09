            <p class="significado centrar">Todos los campos son obligatorios</p>
            
            <fieldset>
                <legend>Información Personal</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="nombre">Nombre(s):</label>
                    <input type="text" placeholder="Nombre(s) (3 caracteres min.)" id="nombre" name="nombre" value="<?php echo sanit($vendedor->Nombre); ?>" <?php echo isset($id) ? '' : 'autofocus'; ?> required>
                    <!-- "name" es el nombre de la llave de lo que se está enviando -->
                    <!-- "value" para no perder campos llenados cada que haya un error -->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el autofocus -->
                    <!-- sanit es una funcion de funciones.php para neutralizar entradas maliciosas -->
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="apellidop">Apellido Paterno:</label>
                    <input type="text" placeholder="Apellido Paterno (3 caracteres min.)" id="apellidop" name="apellidop" value="<?php echo sanit($vendedor->ApellidoP); ?>" required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="apellidom">Apellido Materno:</label>
                    <input type="text" placeholder="Apellido Materno (3 caracteres min.)" id="apellidom" name="apellidom" value="<?php echo sanit($vendedor->ApellidoM); ?>" required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="fechanac">Fecha de Nacimiento:</label>
                    <input type="date" id="fechanac" name="fechanac" value="<?php echo sanit($vendedor->FechaNac); ?>" required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label">Género:</label>

                    <div class="forma-radiobuttons">
                        <label class="campo-especifico__label" for="masculino">Masculino</label>
                        <input type="radio" name="genero" value="Masculino" id="masculino" <?php echo $vendedor->Genero === 'Masculino' ? 'checked' : ''; ?> required>

                        <label class="campo-especifico__label" for="femenino">Femenino</label>
                        <input type="radio" name="genero" value="Femenino" id="femenino" <?php echo $vendedor->Genero === 'Femenino' ? 'checked' : ''; ?> >
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Información Adicional</legend>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" placeholder="40 caracteres min. | Ej: Poniente #2, U.H. Pemex, Tula de Allende, Hgo." value="<?php echo sanit($vendedor->Direccion); ?>" required></input>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="telefono">Teléfono:</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="10 dígitos." value="<?php echo sanit($vendedor->Telefono); ?>" required>
                </div>
            </fieldset>
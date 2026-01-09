            <p class="significado centrar">Todos los campos son obligatorios</p>

            <fieldset>
                <legend>Información General</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="titulo">Título:</label>
                    <input type="text" placeholder="Título (10 caracteres min.)" id="titulo" name="titulo" value="<?php echo sanit($blog->Titulo); ?>" <?php echo isset($id) ? '' : 'autofocus'; ?> required>
                    <!-- "name" es el nombre de la llave de lo que se está enviando -->
                    <!-- "value" para no perder campos llenados cada que haya un error -->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el autofocus -->
                    <!-- sanit es una funcion de funciones.php para neutralizar entradas maliciosas -->
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="imagen">Imagen:</label>
                    <!-- tipo de dato "file" para subir archivos -->
                    <!-- accept es el tipo de archivo-->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el required -->
                    <input type="file" id="imagen" accept="image/jpeg, image/png" name="imagen" <?php echo isset($id) ? '' : 'required'; ?> >

                    <?php
                        // Si ya existe una imagen (para pagina de actualizar) 
                        if($blog->Imagen){ ?>
                            <p class="significado-galeria centrar">Si deseas actualizar la imagen, sube otra que reemplace la existente</p>
                            <img src="/imagenes/<?php echo sanit($blog->Imagen); ?>" class="imagen-preview" alt="imagen-blog" loading="lazy">
                        <?php
                        }
                        ?>
                </div>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="descripcion">Descripción:</label>
                    <input type="text" id="descripcion" name="descripcion" placeholder="60 caracteres min. | 110 caracteres max." value="<?php echo sanit($blog->Descripcion); ?>" required></input>
                </div>
            </fieldset>

            <fieldset>
                <legend>Escribir Entrada</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="autor">Autor:</label>
                    <input type="text" placeholder="Autor (3 caracteres min.)" id="autor" name="autor" value="<?php echo sanit($blog->Autor); ?>" required>
                </div>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="contenido">Contenido:</label>
                    <textarea id="contenido" name="contenido" placeholder="50 caracteres min." required><?php echo sanit($blog->Contenido); ?></textarea>
                </div>
            </fieldset>
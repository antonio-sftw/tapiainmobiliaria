            <p class="significado centrar">Todos los campos son obligatorios</p>
            
            <fieldset>
                <legend>Información General</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="titulo">Título:</label>
                    <input type="text" placeholder="Título (10 caracteres min.)" id="titulo" name="titulo" value="<?php echo sanit($propiedad->Titulo); ?>" <?php echo isset($id) ? '' : 'autofocus'; ?> required>
                    <!-- "name" es el nombre de la llave de lo que se está enviando -->
                    <!-- "value" para no perder campos llenados cada que haya un error -->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el autofocus -->
                    <!-- sanit es una funcion de funciones.php para neutralizar entradas maliciosas -->
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="precio">Precio:</label>
                    <input type="number" placeholder="Precio" id="precio" name="precio" value="<?php echo sanit($propiedad->Precio); ?>" min="0" required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="direccion">Dirección:</label>
                    <input type="text" placeholder="40 caracteres min. | Ej: Poniente #2, U.H. Pemex, Tula de Allende, Hgo." id="direccion" name="direccion" value="<?php echo sanit($propiedad->Direccion); ?>" required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="imagen">Imagen:</label>
                    <!-- tipo de dato "file" para subir archivos -->
                    <!-- accept es el tipo de archivo-->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el required -->
                    <input type="file" id="imagen" accept="image/jpeg, image/png" name="imagen" <?php echo isset($id) ? '' : 'required'; ?> >

                    <?php
                        // Si ya existe una imagen (para pagina de actualizar) 
                        if($propiedad->Imagen){ ?>
                            <p class="significado-galeria centrar">Si deseas actualizar la imagen, sube otra que reemplace la existente</p>
                            <img src="/imagenes/<?php echo sanit($propiedad->Imagen); ?>" class="imagen-preview" alt="imagen-propiedad" loading="lazy">
                        <?php
                        }
                        ?>
                </div>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="descripcion">Descripción Preview:</label>
                    <input type="text" id="descripcion" name="descripcion" class="preview" placeholder="50 caracteres min. | 100 caracteres max." value="<?php echo sanit($propiedad->Descripcion); ?>" required></input>
                </div>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="descripcionlarga">Descripción Completa:</label>
                    <textarea id="descripcionlarga" name="descripcionlarga" placeholder="50 caracteres min." required><?php echo sanit($propiedad->DescripcionLarga); ?></textarea>
                </div>
            </fieldset>

            <fieldset>
                <legend>Información de la Propiedad</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="habitaciones">Habitaciones:</label>
                    <input type="number" placeholder="Ej: 2" id="habitaciones" name="habitaciones" value="<?php echo sanit($propiedad->Habitaciones); ?>" min="1" max="9" required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="wc">Baños:</label>
                    <input type="number" placeholder="Ej: 1" id="wc" name="wc" value="<?php echo sanit($propiedad->Wc); ?>" min="1" max="9" required>
                </div>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="estacionamiento">Estacionamientos:</label>
                    <input type="number" placeholder="Ej: 3" id="estacionamiento" name="estacionamiento" value="<?php echo sanit($propiedad->Estacionamiento); ?>" min="0" max="9" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Galería</legend>

                <div class="campo-especifico">
                    <label class="campo-especifico__label" for="galeria">Galería:</label>
                    <?php
                        // Para la pagina de crear
                        if(!isset($id)){ ?>
                            <p class="significado-galeria">Selecciona 12 imágenes para la galeria:</p>
                        <?php
                        }
                        ?>
                    <!-- tipo de dato "file" para subir archivos -->
                    <!-- accept es el tipo de archivo-->
                    <!-- Arreglo en name y multipe para subir varios archivos -->
                    <!-- isset id aqui para que detecte si es la pagina de crear o de actualizar y poner o no el required -->
                    <input type="file" id="galeria" accept="image/jpeg, image/png" name="galeria[]" <?php echo isset($id) ? '' : 'required'; ?> multiple="">

                    <?php
                        // Si esta en la pagina de actualizar
                        if(isset($id)){ ?>
                            <p class="significado-galeria centrar">Si deseas actualizar la galería, debes subir 12 imágenes que reemplacen las existentes</p>

                            <div class="galeria-admin">
                                <!-- Operador ternario para tomar el nombreinicial si es que se cambio el titulo de la propiedad en actualizar y tuvo errores -->
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/0.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/1.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/2.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/3.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/4.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/5.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/6.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/7.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/8.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/9.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/10.jpg" alt="imagen galeria" loading="lazy">
                                <img class="imagen-preview-galeria" src="/galeriaProp/<?php echo ($nombreinicial !== '') ? $nombreinicial : sanit($propiedad->Titulo); ?>/thumb/11.jpg" alt="imagen galeria" loading="lazy">
                            </div>
                        <?php
                        }
                        ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Vendedor</legend>

                <div class="campo-especifico"> 
                    <label class="campo-especifico__label" for="vendedor">Vendedor</label>
                    <select name="vendedor" id="vendedor" required>
                        <option disabled selected value="">-- Seleccione --</option>
                        <?php
                            // Consultar la BD para obtener los vendedores
                            // Iterando
                            foreach($vendedor as $vendedorIndividual){ ?>
                                <option <?php echo ($propiedad->VendedorId == $vendedorIndividual->Id) ? 'selected' : ''; ?> value="<?php echo sanit($vendedorIndividual->Id); ?>"><?php echo sanit($vendedorIndividual->Nombre) . " " . sanit($vendedorIndividual->ApellidoP); ?></option>
                            <?php    
                            }
                            ?>
                        <!-- el operador ternario antes de value es para guardar la seleccion aunque el formulario tenga errores -->
                    </select>
                </div>
            </fieldset>
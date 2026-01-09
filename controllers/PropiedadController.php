<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar los modelos y el router
use MVC\Router; // router
use Model\Propiedad; // modelo
use Model\Vendedor; // modelo
use Intervention\Image\ImageManagerStatic as Image; // importar la clase de la libreria instalada video 357

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface PropiedadControllerInterfaz {
    public static function crear(Router $router) : void;
    public static function actualizar(Router $router) : void;
    public static function eliminar() : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DEL MODEL "PROPIEDAD"

class PropiedadController implements PropiedadControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de crear propiedad
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function crear(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todos los vendedores
        $vendedor = Vendedor::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($vendedor);
        // Si el arreglo se retornó vacio y no hay vendedores guardados
        if(empty($vendedor)){ 
            // Error, no hay vendedores y no es posible crear una nueva propiedad
            header('Location: /admin?operacion=15');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Propiedad::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Propiedad

        // Se crea una instancia de la clase
        // Por ahora esta vacia, se llenará hasta que se envien los datos por medio de POST
        $propiedad = new Propiedad;
        // vardump($propiedad);

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // Se crea una instancia de la clase y se le pasa el arreglo POST como constructor
            // Ahora si se va a llenar
            $propiedad = new Propiedad($_POST);
            $propiedad->Por = $autenticar['nombreusuario']; // para el historial y auditoria
            // vardump($propiedad);

            // variable para mandar al metodo validar de la clase propiedad
            $nuevo = true;

            // Se accede al metodo "validar" de la instancia propiedad, valida los datos del formulario
            // Se le pasa la variable de nuevo para una validacion dentro de ese metodo, si es false la ignora
            $errores = $propiedad->validar($nuevo); // recibe el arreglo que retorna el metodo validar de la clase Propiedad

            // Si se subieron menos o mas de 12 imagenes en la galeria
            if(count($_FILES['galeria']['name']) !== 12){
                $errores [] = "Se deben ingresar 12 imagenes para la galeria";
            }

            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...
                // Subida de Archivos (imagenes)****************************************************************************
                // vardump($_FILES);
                $imagen = $_FILES['imagen']; // el name del input HTML
                // Generar un nombre aleatorio
                // funcion que renombra el archivo aplicando hasheado, claves unicas y rand
                $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

                // Setear la imagen
                if($imagen['tmp_name']){
                    // Realizar resize a la imagen con libreria Inervention Image
                    // Para que todas las imagenes sean de la misma medida 800x600 px
                    // Se accede al metodo estatico make de la clase
                    $image = Image::make($imagen['tmp_name'])->fit(800,600);
                    // Realizar resize al logo.png
                    $imagepng = Image::make(CARPETA_IMAGENES_URL . '/logo.png')->resize(80,71);
                    // Insertarlo como marca de agua en la foto subida
                    $image->insert($imagepng, 'bottom-right', 40, 40);
                    
                    // Se accede al metodo "setImagen" de la instancia propiedad, guarda el nombre de la imagen en la instancia
                    $propiedad->setImagen($nombreImagen);   
                }
                // Subida de Archivos (imagenes)****************************************************************************
                
                // Subida de archivos (galeria)****************************************************************************
                // vardump($_FILES);
                // Crear carpeta galeriaProp
                // Si no existe aun...
                if(!is_dir(CARPETA_GALERIAPROP_URL)){ // CARPETA_GALERIAPROP_URL es una constante definida en funciones.php
                    mkdir(CARPETA_GALERIAPROP_URL); //... crea la carpeta
                }

                // Crear la carpeta de la propiedad con su nombre, funcion trim para evitar errores si hay algun espacio en blanco
                $carpetaIndividual = CARPETA_GALERIAPROP_URL . trim($propiedad->Titulo);
                mkdir($carpetaIndividual); 
                // Crear las carpetas para dividir las imagenes chicas y grandes
                $grande = $carpetaIndividual . '/grande/';
                mkdir($grande); 
                $thumb = $carpetaIndividual . '/thumb/';
                mkdir($thumb); 

                $galeria = $_FILES['galeria']; // el name del input HTML

                // Recorrer el arreglo para guardar cada imagen 
                for($i = 0; $i < count($galeria['tmp_name']); $i++){
                    // Generar un nombre
                    $nombreimgG = $i . ".jpg";

                    // Setear la imagen
                    
                    // Realizar resize a la imagen con libreria Inervention Image
                    // Para que todas las imagenes grandes sean de la misma medida 1000x6667 px
                    // Para que todas las imagenes pequeñas sean de la misma medida 200x133 px
                    // Se accede al metodo estatico make de la clase
                    $imgGgrande = Image::make($galeria['tmp_name'][$i])->fit(1000,667);
                    $imgGthumb = Image::make($galeria['tmp_name'][$i])->fit(200,133);
                    // Realizar resize al logo.png
                    $imagepng = Image::make(CARPETA_IMAGENES_URL . '/logo.png')->resize(90,81);
                    // Insertarlo como marca de agua en la foto grande
                    $imgGgrande->insert($imagepng, 'bottom-right', 50, 50); 

                    // Se accede al metodo "save" de Intervention Image, guarda la imagen en servidor, su parametro es el destino de la imagen y la calidad
                    $imgGgrande->save($grande . $nombreimgG, 100);
                    $imgGthumb->save($thumb . $nombreimgG, 100);
                }
                // Subida de archivos (galeria)****************************************************************************
                
                // Crear carpeta imagenes
                // Si no existe aun...
                if(!is_dir(CARPETA_IMAGENES_URL)){ // CARPETA_IMAGENES es una constante definida en funciones.php
                    mkdir(CARPETA_IMAGENES_URL); //... crea la carpeta
                }   
                // Se accede al metodo "save" de Intervention Image, guarda la imagen en servidor, su parametro es el destino de la imagen y la calidad
                $image->save(CARPETA_IMAGENES_URL . $nombreImagen, 100);

                // Se accede al metodo "crear" de la instancia propiedad, guarda todo en la BD
                $resultado = $propiedad->crear(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=1');
                }
                if(!$resultado){
                    // Si no, error
                    header('Location: /admin?operacion=13');
                }
            }
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/propiedades/crear', [ // mandar llamar un metodo dentro de otro metodo
            'propiedad' => $propiedad,
            'vendedor' => $vendedor,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de actualizar propiedad
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function actualizar(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // Primero que nada, validar si el id de la url es un id valido de la BD
        $id = $_GET['id'] ?? null; // ?? es null si no se le pasa un id
        // Si el id no es null...
        if(!is_null($id)){
            // La funcion esta cargada en el archivo "app"
            validarID($id);
        }else{
            // Si es null...
            header('Location: /admin');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener la propiedad con el id solicitado
        $propiedad = Propiedad::find($id); // recibe el objeto que retorna el metodo estatico find de la clase
        
        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($propiedad)){
            header('Location: /admin');
        }

        // Metodo estatico para consultar la BD y obtener todos los vendedores
        $vendedor = Vendedor::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($vendedor);
        // Si el arreglo se retornó vacio y no hay vendedores guardados
        if(empty($vendedor)){ 
            // Error, no hay vendedores y no es posible actualizar la propiedad
            header('Location: /admin?operacion=16');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Propiedad::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Propiedad

        // Inicializar arreglo, este se va a llenar con los valores de POST y se va a mandar al metodo sincronizar de la clase
        $argumentos = [];

        // Inicializar variable para saber si se cambio el nombre, tambien se usa en formulario.php de Propiedades
        $nombreinicial = '';
        // Inicializar variable para mandar al metodo validar de la clase propiedad
        $cambio = false;

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // vardump($propiedad);
            // vardump($_POST);

            // Asignar los atributos (mapear para ver si cambio algo)
            $argumentos['Titulo'] = $_POST['titulo'] ?? null; // si no esta presente (no se hizo ningun cambio)
            $argumentos['Precio'] = $_POST['precio'] ?? null;
            $argumentos['Direccion'] = $_POST['direccion'] ?? null;
            $argumentos['Descripcion'] = $_POST['descripcion'] ?? null;
            $argumentos['DescripcionLarga'] = $_POST['descripcionlarga'] ?? null;
            $argumentos['Habitaciones'] = $_POST['habitaciones'] ?? null;
            $argumentos['Wc'] = $_POST['wc'] ?? null;
            $argumentos['Estacionamiento'] = $_POST['estacionamiento'] ?? null;
            $argumentos['VendedorId'] = $_POST['vendedor'] ?? null;
            $argumentos['Por'] = $autenticar['nombreusuario']; // para el historial y auditoria

            // Si se cambio el nombre
            if($_POST['titulo'] !== $propiedad->Titulo){
                //variable para saber si cambio el titulo y renombrar la carpeta de galeria de la propiedad
                $nombreinicial = $propiedad->Titulo;
                // variable para mandar al metodo validar de la clase propiedad
                $cambio = true;
            }

            // Se accede al metodo "sincronizar" del objeto propiedad, escribe los nuevos datos en el objeto propiedad
            $propiedad->sincronizar($argumentos);
            // vardump($propiedad);
            
            // Se accede al metodo "validar" de la instancia propiedad, valida los datos del formulario
            // Se le pasa la variable de cambio para una validacion dentro de ese metodo, si es false la ignora
            $errores = $propiedad->validar($cambio); // recibe el arreglo que retorna el metodo validar de la clase Propiedad

            // Si se subio una imagen en el input de galeria y no fueron las 12
            if($_FILES['galeria']['name'][0] !== ''){
                if(count($_FILES['galeria']['name']) !== 12){
                    $errores [] = "Se deben ingresar 12 imagenes para reemplazar la galeria existente";
                }
            }
                    
            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...

                // Subida de Archivos (imagenes)************************************************************************
                // vardump($_FILES);
                $imagen = $_FILES['imagen']; // el name del input HTML
                // Si se subio una imagen nueva...
                if($imagen['name'] !== ''){
                    // Generar un nombre aleatorio
                    // funcion que renombra el archivo aplicando hasheado, claves unicas y rand
                    $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

                    // Setear la imagen
                    if($imagen['tmp_name']){
                        // Realizar resize a la imagen con libreria Inervention Image
                        // Para que todas las imagenes sean de la misma medida 800x600 px
                        // Se accede al metodo estatico make de la clase
                        $image = Image::make($imagen['tmp_name'])->fit(800,600);
                        // Realizar resize al logo.png
                        $imagepng = Image::make(CARPETA_IMAGENES_URL . '/logo.png')->resize(80,71);
                        // Insertarlo como marca de agua en la foto subida
                        $image->insert($imagepng, 'bottom-right', 40, 40);
                        
                        // Se accede al metodo "setImagen" de la instancia propiedad, guarda el nombre de la imagen en la instancia
                        $propiedad->setImagen($nombreImagen);   
                    }
                }
                // Subida de Archivos (imagenes)************************************************************************

                // Subida de archivos (galeria)****************************************************************************
                // vardump($_FILES);
                // Si se cambio el titulo de la propiedad
                if($cambio){
                    // Cambiar nombre de la carpeta por el nuevo nombre
                    if(is_dir(CARPETA_GALERIAPROP_URL . $nombreinicial)){
                        rename(CARPETA_GALERIAPROP_URL . $nombreinicial, CARPETA_GALERIAPROP_URL . $propiedad->Titulo);
                    }
                }

                // Si se subieron nuevas fotos para la galeria
                if($_FILES['galeria']['name'][0] !== ''){
                    // Funcion definida en funciones.php para eliminar la carpeta de galeria de una propiedad, retorna un bool
                    eliminarGaleria('../galeriaProp/' . $propiedad->Titulo);

                    // Crear carpeta galeriaProp
                    // Si no existe aun...
                    if(!is_dir(CARPETA_GALERIAPROP_URL)){ // CARPETA_GALERIAPROP_URL es una constante definida en funciones.php
                        mkdir(CARPETA_GALERIAPROP_URL); //... crea la carpeta
                    }

                    // Crear la carpeta de la propiedad con su nombre
                    $carpetaIndividual = CARPETA_GALERIAPROP_URL . $propiedad->Titulo;
                    mkdir($carpetaIndividual); 
                    // Crear las carpetas para dividir las imagenes chicas y grandes
                    $grande = $carpetaIndividual . '/grande/';
                    mkdir($grande); 
                    $thumb = $carpetaIndividual . '/thumb/';
                    mkdir($thumb); 

                    $galeria = $_FILES['galeria']; // el name del input HTML

                    // Recorrer el arreglo para guardar cada imagen 
                    for($i = 0; $i < count($galeria['tmp_name']); $i++){
                        // Generar un nombre aleatorio
                        // funcion que renombra el archivo aplicando hasheado, claves unicas y rand
                        $nombreimgG = $i . ".jpg";

                        // Setear la imagen
                        
                        // Realizar resize a la imagen con libreria Inervention Image
                        // Para que todas las imagenes grandes sean de la misma medida 1000x6667 px
                        // Para que todas las imagenes pequeñas sean de la misma medida 200x133 px
                        // Se accede al metodo estatico make de la clase
                        $imgGgrande = Image::make($galeria['tmp_name'][$i])->fit(1000,667);
                        $imgGthumb = Image::make($galeria['tmp_name'][$i])->fit(200,133);
                        // Realizar resize al logo.png
                        $imagepng = Image::make(CARPETA_IMAGENES_URL . '/logo.png')->resize(90,81);
                        // Insertarlo como marca de agua en la foto grande
                        $imgGgrande->insert($imagepng, 'bottom-right', 50, 50); 

                        // Se accede al metodo "save" de Intervention Image, guarda la imagen en servidor, su parametro es el destino de la imagen y la calidad
                        $imgGgrande->save($grande . $nombreimgG, 100);
                        $imgGthumb->save($thumb . $nombreimgG, 100);
                    }
                }
                // Subida de archivos (galeria)****************************************************************************

                // Crear carpeta imagenes
                // Si no existe aun...
                if(!is_dir(CARPETA_IMAGENES_URL)){ // CARPETA_IMAGENES es una constante definida en funciones.php
                    mkdir(CARPETA_IMAGENES_URL); //... crea la carpeta
                }
                // Si se subio una imagen nueva...
                if($imagen['name'] !== ''){
                    // Se accede al metodo "save" de Intervention Image, guarda la imagen en servidor, su parametro es el destino de la imagen y la calidad
                    $image->save(CARPETA_IMAGENES_URL . $nombreImagen, 100);
                }   

                // Se accede al metodo "actualizar" de la instancia propiedad, guarda cambios en la BD
                $resultado = $propiedad->actualizar(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=2');
                }
                if(!$resultado){
                    // Si no, error
                    header('Location: /admin?operacion=13');
                }
            }
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/propiedades/actualizar', [ // mandar llamar un metodo dentro de otro metodo
            'id' => $id,
            'nombreinicial' => $nombreinicial,
            'propiedad' => $propiedad,
            'vendedor' => $vendedor,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de eliminar propiedad
    // (Static)
    // El metodo no retorna nada
    public static function eliminar() : void{

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // Envio de formulario y para eliminacion de registros VIDEO 317
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $id = $_POST['id'];
            $tipo = $_POST['tipo'];

            // Comprobar que sea un id real y no mamadas
            $valido = filter_var($id, FILTER_VALIDATE_INT);

            // Comprobar que sea un tipo real y no mamadas
            // La funcion esta cargada en el archivo "app"
            $validotipo = validarValue($tipo);

            // Si ambas validaciones son true
            if($valido && $validotipo){ 
                // eliminar propiedad
                if($tipo === 'propiedad' && $tiempo_transcurrido < 900){
                    // CONTROLADOR ACCEDE AL MODELO

                    // Metodo estatico para consultar la BD y obtener la propiedad con el id solicitado
                    $propiedad = Propiedad::find($valido); // recibe el objeto que retorna el metodo estatico find de la clase

                    // Para el historial y auditoria ************************************************************************
                    // Asignar los atributos (mapear para ver si cambio algo)
                    $argumentos = [];
                    $argumentos['Por'] = $autenticar['nombreusuario'];

                    // Se accede al metodo "sincronizar" del objeto propiedad, escribe los nuevos datos en el objeto propiedad
                    $propiedad->sincronizar($argumentos);
                    // vardump($propiedad);

                    // Se accede al metodo "actualizar" de la instancia propiedad, guarda cambios en la BD
                    $propiedad->actualizar();
                    // Para el historial y auditoria ************************************************************************

                    // Se accede al metodo "eliminar" del objeto propiedad, elimina el registro
                    $resultado = $propiedad->eliminar(); // la variable almacena lo que el metodo retorna

                    // Funcion definida en funciones.php para eliminar la carpeta de galeria de una propiedad, retorna un bool
                    $eliminarGaleria = eliminarGaleria(CARPETA_GALERIAPROP_URL . $propiedad->Titulo);

                    if($resultado && $eliminarGaleria){ // si todo está correcto y se elimina de la BD...
                        // echo "Eliminado";
                        // ... redirige al usuario a la pagina de admin principal
                        // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                        header('Location: /admin?operacion=3');
                    }
                    if(!$resultado){
                        // Si no, error
                        header('Location: /admin?operacion=13');
                    }
                } 
            }
        }
    }
}
<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar las clases/modelos/router
use MVC\Router; // router
use Model\Blog; // modelo
use Intervention\Image\ImageManagerStatic as Image; // importar la clase de la libreria instalada video 357

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface BlogControllerInterfaz {
    public static function crear(Router $router) : void;
    public static function actualizar(Router $router) : void;
    public static function eliminar() : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DEL MODEL "BLOG"

class BlogController implements BlogControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de crear entrada de blog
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

        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Blog::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Blog

        // Se crea una instancia de la clase
        // Por ahora esta vacia, se llenará hasta que se envien los datos por medio de POST
        $blog = new Blog();
        // vardump($blog);

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // Se crea una instancia de la clase y se le pasa el arreglo POST como constructor
            // Ahora si se va a llenar
            $blog = new Blog($_POST);
            $blog->Por = $autenticar['nombreusuario']; // para el historial y auditoria
            // vardump($blog);
            
            // Se accede al metodo "validar" de la instancia blog, valida los datos del formulario
            $errores = $blog->validar(); // recibe el arreglo que retorna el metodo validar de la clase Blog

            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...
                
                // Subida de Archivos (imagenes)****************************************************************************
                // vardump($_FILES);
                $imagen = $_FILES['imagen']; // el name del input HTML
                // Generar un nombre aleatorio
                // funcion que renombra el archivo aplicando hasheado, claves unicas y rand
                $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";

                // Setear la imagen
                if($imagen['tmp_name']){
                    // Realizar resize a la imagen con libreria Intervention Image
                    // Para que todas las imagenes sean de la misma medida 800x600 px
                    // Se accede al metodo estatico make de la clase
                    $image = Image::make($imagen['tmp_name'])->fit(800,600);
                    
                    // Se accede al metodo "setImagen" de la instancia blog, guarda el nombre de la imagen en la instancia
                    $blog->setImagen($nombreImagen);   
                }
                // Subida de Archivos (imagenes)****************************************************************************

                // Crear carpeta imagenes
                // Si no existe aun...
                if(!is_dir(CARPETA_IMAGENES_URL)){ // CARPETA_IMAGENES es una constante definida en funciones.php
                    mkdir(CARPETA_IMAGENES_URL); //... crea la carpeta
                }   
                // Se accede al metodo "save" de Intervention Image, guarda la imagen en servidor, su parametro es el destino de la imagen y la calidad
                $image->save(CARPETA_IMAGENES_URL . $nombreImagen, 100);

                // Se accede al metodo "crear" de la instancia blog, guarda todo en la BD
                $resultado = $blog->crear(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=4');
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
        $router->view('admin/blog/crear', [ // mandar llamar un metodo dentro de otro metodo
            'blog' => $blog,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de actualizar entrada de blog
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

        // Metodo estatico para consultar la BD y obtener la entrada con el id solicitado
        $blog = Blog::find($id); // recibe el objeto que retorna el metodo estatico find de la clase

        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($blog)){
            header('Location: /admin');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Blog::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Blog

        // Inicializar arreglo, este se va a llenar con los valores de POST y se va a mandar al metodo sincronizar de la clase
        $argumentos = [];

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // vardump($blog);
            // vardump($_POST);

            // Asignar los atributos (mapear para ver si cambio algo)
            $argumentos['Titulo'] = $_POST['titulo'] ?? null; // si no esta presente (no se hizo ningun cambio)
            $argumentos['Descripcion'] = $_POST['descripcion'] ?? null;
            $argumentos['Contenido'] = $_POST['contenido'] ?? null;
            $argumentos['Autor'] = $_POST['autor'] ?? null;
            $argumentos['Por'] = $autenticar['nombreusuario']; // para el historial y auditoria

            // Se accede al metodo "sincronizar" del objeto blog, escribe los nuevos datos en el objeto blog
            $blog->sincronizar($argumentos);
            // vardump($blog);
            
            // Se accede al metodo "validar" de la instancia blog, valida los datos del formulario
            $errores = $blog->validar(); // recibe el arreglo que retorna el metodo validar de la clase Blog
            
            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...
                
                // Subida de Archivos (imagenes)***********************************************************************
                $imagen = $_FILES['imagen']; // el name del input HTML
                // Si se subio una imagen nueva...
                if($imagen['name'] !== ''){
                    // Generar un nombre aleatorio
                    // funcion que renombra el archivo aplicando hasheado, claves unicas y rand
                    $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";
                    
                    // Setear la imagen
                    if($imagen['tmp_name']){
                        // Realizar resize a la imagen con libreria Intervention Image
                        // Para que todas las imagenes sean de la misma medida 800x600 px
                        $image = Image::make($imagen['tmp_name'])->fit(800,600);
                        // Se accede al metodo "setImagen" de la instancia blog, guarda el nombre de la imagen en la BD
                        $blog->setImagen($nombreImagen);   
                    }
                }
                // Subida de Archivos (imagenes)***********************************************************************
    
                // Crear carpeta imagenes
                // Si no existe aun...
                if(!is_dir(CARPETA_IMAGENES_URL)){ // CARPETA_IMAGENES es una constante definida en funciones.php
                    mkdir(CARPETA_IMAGENES_URL); //... crea la carpeta
                }
                // Si se subio una imagen nueva...
                if($imagen['name'] !== ''){
                    // Se accede al metodo "save" de Intervention Image, guarda la imagen en servidor, su parametro es el destino de la imagen
                    $image->save(CARPETA_IMAGENES_URL . $nombreImagen);
                }   
    
                // Se accede al metodo "actualizar" de la instancia blog, guarda cambios en la BD
                $resultado = $blog->actualizar(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=5');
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
        $router->view('admin/blog/actualizar', [ // mandar llamar un metodo dentro de otro metodo
            'id' => $id,
            'blog' => $blog,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de eliminar entrada de blog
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
                // eliminar blog
                if($tipo === 'blog' && $tiempo_transcurrido < 900){
                    // CONTROLADOR ACCEDE AL MODELO

                    // Metodo estatico para consultar la BD y obtener la entrada con el id solicitado
                    $blog = Blog::find($valido); // recibe el objeto que retorna el metodo estatico find de la clase

                    // Para el historial y auditoria ************************************************************************
                    // Asignar los atributos (mapear para ver si cambio algo)
                    $argumentos = [];
                    $argumentos['Por'] = $autenticar['nombreusuario'];

                    // Se accede al metodo "sincronizar" del objeto blog, escribe los nuevos datos en el objeto blog
                    $blog->sincronizar($argumentos);
                    // vardump($blog);

                    // Se accede al metodo "actualizar" de la instancia blog, guarda cambios en la BD
                    $blog->actualizar();
                    // Para el historial y auditoria ************************************************************************

                    // Se accede al metodo "eliminar" del objeto blog, elimina el registro
                    $resultado = $blog->eliminar(); // la variable almacena lo que el metodo retorna

                    if($resultado){ // si todo está correcto y se elimina de la BD...
                        // echo "Eliminado";
                        // ... redirige al usuario a la pagina de admin principal
                        // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                        header('Location: /admin?operacion=6');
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
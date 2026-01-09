<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar los modelos y el router
use MVC\Router; // router
use Model\Propiedad; // modelo
use Model\Blog; // modelo
use Model\Testimonio; // modelo
use Model\Vendedor; // modelo
use Model\Usuario; // modelo
use Model\Historial; // modelo

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface IndexAdminControllerInterfaz {
    public static function index(Router $router) : void;
    public static function propiedades(Router $router) : void;
    public static function entradas(Router $router) : void;
    public static function testimonios(Router $router) : void;
    public static function vendedores(Router $router) : void;
    public static function usuarios(Router $router) : void;
    public static function historial(Router $router) : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DEL INDEX DE ADMINISTRADOR

class IndexAdminController implements IndexAdminControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista del index de administrador
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function index(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // Si el usuario en sesion elimino su propio usuario

        // Crear la conexion a la BD
        $db = conectar(); // la variable almacena lo que la funcion retorna

        $query = "SELECT * FROM usuarios WHERE User = '${autenticar["nombreusuario"]}'";
        // se accede al metodo "query" de la instancia db que recibe la consulta como parametro, el resultado se almacena en la variable como un objeto
        // $resultado = $db->query($query); 

        // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
        $stmt = $db->prepare($query);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $stmt->close(); 
        // Validar que exista un registro, si es 1 si existe
        // lo que almacena "resultado" es un objeto y con la sintaxis de flecha se puede acceder a una propiedad de el
        if($resultado->num_rows === 0){
            header('Location: /');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todas las propiedades
        $propiedad = Propiedad::some(3); // recibe el arreglo que retorna el metodo estatico some de la clase
        // vardump($propiedad);

        // Metodo estatico para consultar la BD y obtener todas las entradas de blog
        $blog = Blog::some(3); // recibe el arreglo que retorna el metodo estatico some de la clase
        // vardump($blog);

        // Metodo estatico para consultar la BD y obtener todos los testimonios
        $testimonio = Testimonio::some(3); // recibe el arreglo que retorna el metodo estatico some de la clase
        // vardump($testimonio);

        // Metodo estatico para consultar la BD y obtener todos los vendedores
        $vendedor = Vendedor::some(3); // recibe el arreglo que retorna el metodo estatico some de la clase
        // vardump($vendedor);

        // Metodo estatico para consultar la BD y obtener todos los usuarios
        $usuario = Usuario::some(3); // recibe el arreglo que retorna el metodo estatico some de la clase
        // vardump($usuario);

        // Metodo estatico para consultar la BD y obtener el historial
        $historial = Historial::some(3); // recibe el arreglo que retorna el metodo estatico some de la clase
        // vardump($usuario);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        // Mensaje de aviso si se creo, modifico o elimino algo
        // Saca el valor de la url cuando la operacion es exitosa y se redirige a esta pagina
        // 1 = Propiedad creada, 2 = Propiedad modificada, 3 = Propiedad eliminada
        // 4 = Entrada creada, 5 = Entrada modificada, 6 = Entrada eliminada
        // 7 = Vendedor creado, 8 = Vendedor modificado, 9 = Vendedor eliminado
        // 10 = Usuario creado, 11 = Usuario modificado, 12 = Usuario eliminado
        // ?? null: si la propiedad operacion del arreglo asoc $_GET existe, asignala a la variable "operacion"
        // ?? null es para la primera vez que se entra a la pagina de admin o si no se realiza ninguna operacion
        // ?? null ve que no existe y la vuelve null
        $operacion = $_GET['operacion'] ?? null;
        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/index', [ // mandar llamar un metodo dentro de otro metodo
            'db' => $db, // se pasa la conexion con la BD para el query de COUNT Vendedores
            'autenticar' => $autenticar, 
            'operacion' => $operacion,
            'propiedad' => $propiedad,
            'blog' => $blog,
            'testimonio' => $testimonio,
            'vendedor' => $vendedor,
            'usuario' => $usuario,
            'historial' => $historial
        ]); 
    }

    // Metodo para mostrar la vista de todas las propiedades
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function propiedades(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todas las pripiedades
        $propiedad = Propiedad::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($propiedad);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/propiedades/propiedades', [ // mandar llamar un metodo dentro de otro metodo
            'propiedad' => $propiedad
        ]);
    }

    // Metodo para mostrar la vista de todas las entradas de blog
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function entradas(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todas las entradas de blog
        $blog = Blog::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($blog);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/blog/entradas-de-blog', [ // mandar llamar un metodo dentro de otro metodo
            'blog' => $blog
        ]);
    }

    // Metodo para mostrar la vista de todos los testimonios
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function testimonios(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todos los testimonios
        $testimonio = Testimonio::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($testimonio);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/testimonios/testimonios', [ // mandar llamar un metodo dentro de otro metodo
            'testimonio' => $testimonio
        ]);
    }

    // Metodo para mostrar la vista de todas los vendedores
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function vendedores(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // Crear la conexion a la BD
        $db = conectar(); // la variable almacena lo que la funcion retorna

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todas los vendedores
        $vendedor = Vendedor::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($vendedor);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/vendedores/vendedores', [ // mandar llamar un metodo dentro de otro metodo
            'db' => $db, // se pasa la conexion con la BD para el query de COUNT Vendedores
            'vendedor' => $vendedor
        ]);
    }

    // Metodo para mostrar la vista de todas los usuarios
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function usuarios(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todas los usuarios
        $usuario = Usuario::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($usuario);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/usuarios/usuarios', [ // mandar llamar un metodo dentro de otro metodo
            'usuario' => $usuario
        ]);
    }

    // Metodo para mostrar la vista de todo el historial
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function historial(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todo el historial
        $historial = Historial::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($historial);

        $fecha = ""; // inicializar variable

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // Variable igual a la fecha seleccionada para enviar como parametro al metodo
            $fecha = $_POST['fecha'];

            // Se accede al metodo estatico porFecha de la clase historial, trae solo los registros de determinado dia
            $historial = Historial::porFecha($fecha);
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/historial/historial', [ // mandar llamar un metodo dentro de otro metodo
            'historial' => $historial,
            'fecha' => $fecha
        ]);
    }
}
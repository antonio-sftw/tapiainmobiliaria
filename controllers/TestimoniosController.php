<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar el modelo y router
use MVC\Router; // router
use Model\Testimonio; // modelo

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface TestimoniosControllerInterfaz {
    public static function crear(Router $router) : void;
    public static function actualizar(Router $router) : void;
    public static function eliminar() : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DEL MODEL "BLOG"

class TestimoniosController implements TestimoniosControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de crear testimonio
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
        $errores = Testimonio::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Testimonio

        // Se crea una instancia de la clase
        // Por ahora esta vacia, se llenará hasta que se envien los datos por medio de POST
        $testimonio = new Testimonio();
        // vardump($testimonio);

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // Se crea una instancia de la clase y se le pasa el arreglo POST como constructor
            // Ahora si se va a llenar
            $testimonio = new Testimonio($_POST);
            $testimonio->Por = $autenticar['nombreusuario']; // para el historial y auditoria
            // vardump($testimonio);
            
            // Se accede al metodo "validar" de la instancia testimonio, valida los datos del formulario
            $errores = $testimonio->validar(); // recibe el arreglo que retorna el metodo validar de la clase Testimonio

            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...

                // Se accede al metodo "crear" de la instancia testimonio, guarda todo en la BD
                $resultado = $testimonio->crear(); // la variable almacena lo que el metodo retorna
                
                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=18');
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
        $router->view('admin/testimonios/crear', [ // mandar llamar un metodo dentro de otro metodo
            'testimonio' => $testimonio,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de actualizar testimonio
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
        $testimonio = Testimonio::find($id); // recibe el objeto que retorna el metodo estatico find de la clase

        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($testimonio)){
            header('Location: /admin');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Testimonio::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Testimonio

        // Inicializar arreglo, este se va a llenar con los valores de POST y se va a mandar al metodo sincronizar de la clase
        $argumentos = [];

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // vardump($testimonio);
            // vardump($_POST);

            // Asignar los atributos (mapear para ver si cambio algo)
            $argumentos['Nombre'] = $_POST['nombre'] ?? null; // si no esta presente (no se hizo ningun cambio)
            $argumentos['Testimonio'] = $_POST['testimonio'] ?? null;
            $argumentos['Por'] = $autenticar['nombreusuario']; // para el historial y auditoria

            // Se accede al metodo "sincronizar" del objeto testimonio, escribe los nuevos datos en el objeto testimonio
            $testimonio->sincronizar($argumentos);
            // vardump($testimonio);
            
            // Se accede al metodo "validar" de la instancia testimonio, valida los datos del formulario
            $errores = $testimonio->validar(); // recibe el arreglo que retorna el metodo validar de la clase Testimonio
            
            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...
    
                // Se accede al metodo "actualizar" de la instancia testimonio, guarda cambios en la BD
                $resultado = $testimonio->actualizar(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=19');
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
        $router->view('admin/testimonios/actualizar', [ // mandar llamar un metodo dentro de otro metodo
            'id' => $id,
            'testimonio' => $testimonio,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de eliminar testimonio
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
                // eliminar testimonio
                if($tipo === 'testimonio' && $tiempo_transcurrido < 900){
                    // CONTROLADOR ACCEDE AL MODELO

                    // Metodo estatico para consultar la BD y obtener la entrada con el id solicitado
                    $testimonio = Testimonio::find($valido); // recibe el objeto que retorna el metodo estatico find de la clase

                    // Para el historial y auditoria ************************************************************************
                    // Asignar los atributos (mapear para ver si cambio algo)
                    $argumentos = [];
                    $argumentos['Por'] = $autenticar['nombreusuario'];

                    // Se accede al metodo "sincronizar" del objeto testimonio, escribe los nuevos datos en el objeto testimonio
                    $testimonio->sincronizar($argumentos);
                    // vardump($testimonio);

                    // Se accede al metodo "actualizar" de la instancia testimonio, guarda cambios en la BD
                    $testimonio->actualizar();
                    // Para el historial y auditoria ************************************************************************

                    // Se accede al metodo "eliminar" del objeto testimonio, elimina el registro
                    $resultado = $testimonio->eliminar(); // la variable almacena lo que el metodo retorna

                    if($resultado){ // si todo está correcto y se elimina de la BD...
                        // echo "Eliminado";
                        // ... redirige al usuario a la pagina de admin principal
                        // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                        header('Location: /admin?operacion=20');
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
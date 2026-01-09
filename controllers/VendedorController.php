<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar el modelo y router
use MVC\Router; // router
use Model\Vendedor; // modelo

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface VendedorControllerInterfaz {
    public static function crear(Router $router) : void;
    public static function actualizar(Router $router) : void;
    public static function eliminar() : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DEL MODEL "VENDEDOR"

class VendedorController implements VendedorControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de crear vendedor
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
        $errores = Vendedor::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Vendedor

        // Se crea una instancia de la clase
        // Por ahora esta vacia, se llenará hasta que se envien los datos por medio de POST
        $vendedor = new Vendedor();
        // vardump($vendedor);

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // Se crea una instancia de la clase y se le pasa el arreglo POST como constructor
            // Ahora si se va a llenar
            $vendedor = new Vendedor($_POST);
            $vendedor->Por = $autenticar['nombreusuario']; // para el historial y auditoria
            // vardump($vendedor);

            $fechanac = $_POST['fechanac'];
            // Se accede al metodo "calculaedad" de la instancia vendedor, calcula la edad y la agrega al objeto
            $vendedor->calculaedad($fechanac); // recibe el arreglo que retorna el metodo

            // Se accede al metodo "validar" de la instancia vendedor, valida los datos del formulario
            $errores = $vendedor->validar(); // recibe el arreglo que retorna el metodo validar de la clase Vendedor
        
            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...

                // Se accede al metodo "crear" de la instancia vendedor, guarda todo en la BD
                $resultado = $vendedor->crear(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=7');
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
        $router->view('admin/vendedores/crear', [ // mandar llamar un metodo dentro de otro metodo
            'vendedor' => $vendedor,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de actualizar vendedor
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

        // Metodo estatico para consultar la BD y obtener el vendedor con el id solicitado
        $vendedor = Vendedor::find($id); // recibe el objeto que retorna el metodo estatico find de la clase

        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($vendedor)){
            header('Location: /admin');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Vendedor::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Vendedor

        // Inicializar arreglo, este se va a llenar con los valores de POST y se va a mandar al metodo sincronizar de la clase
        $argumentos = [];

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // vardump($vendedor);
            // vardump($_POST);
    
            // Asignar los atributos (mapear para ver si cambio algo)
            $argumentos['Nombre'] = $_POST['nombre'] ?? null; // si no esta presente (no se hizo ningun cambio)
            $argumentos['ApellidoP'] = $_POST['apellidop'] ?? null;
            $argumentos['ApellidoM'] = $_POST['apellidom'] ?? null;
            $argumentos['Telefono'] = $_POST['telefono'] ?? null;
            $argumentos['Direccion'] = $_POST['direccion'] ?? null;
            $argumentos['Genero'] = $_POST['genero'] ?? null;
            $argumentos['FechaNac'] = $_POST['fechanac'] ?? null;
            $argumentos['Por'] = $autenticar['nombreusuario']; // para el historial y auditoria
            // vardump($argumentos);
    
            $fechanac = $_POST['fechanac'];
            // Se accede al metodo "calculaedad" de la instancia vendedor, calcula la edad y la agrega al objeto
            $vendedor->calculaedad($fechanac);
    
            // Se accede al metodo "sincronizar" del objeto vendedor, escribe los nuevos datos en el objeto vendedor
            $vendedor->sincronizar($argumentos);
            // vardump($vendedor);
            
            // Se accede al metodo "validar" de la instancia vendedor, valida los datos del formulario
            $errores = $vendedor->validar(); // recibe el arreglo que retorna el metodo validar de la clase Vendedor
            
            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...
    
                // Se accede al metodo "actualizar" de la instancia vendedor, guarda cambios en la BD
                $resultado = $vendedor->actualizar(); // la variable almacena lo que el metodo retorna
    
                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=8');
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
        $router->view('admin/vendedores/actualizar', [ // mandar llamar un metodo dentro de otro metodo
            'id' => $id,
            'vendedor' => $vendedor,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de eliminar vendedor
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
                // eliminar vendedor
                if($tipo === 'vendedor' && $tiempo_transcurrido < 900){
                    // Metodo estatico para consultar la BD y obtener al vendedor con el id solicitado
                    $vendedor = Vendedor::find($valido); // recibe el objeto que retorna el metodo estatico find de la clase

                    // Para el historial y auditoria ************************************************************************
                    // Asignar los atributos (mapear para ver si cambio algo)
                    $argumentos = [];
                    $argumentos['Por'] = $autenticar['nombreusuario'];

                    // Se accede al metodo "sincronizar" del objeto vendedor, escribe los nuevos datos en el objeto vendedor
                    $vendedor->sincronizar($argumentos);
                    // vardump($vendedor);

                    // Se accede al metodo "actualizar" de la instancia vendedor, guarda cambios en la BD
                    $vendedor->actualizar();
                    // Para el historial y auditoria ************************************************************************

                    // Se accede al metodo "eliminar" del objeto vendedor, elimina el registro
                    $resultado = $vendedor->eliminar(); // la variable almacena lo que el metodo retorna

                    if($resultado){ // si todo está correcto y se elimina de la BD...
                        // echo "Eliminado";
                        // ... redirige al usuario a la pagina de admin principal
                        // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                        header('Location: /admin?operacion=9');
                    }
                    if(!$resultado){
                        // Si no, error
                        header('Location: /admin?operacion=14');
                    }
                } 
            }
        }
    }
}
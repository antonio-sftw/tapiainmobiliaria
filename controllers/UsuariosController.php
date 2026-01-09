<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar el modelo y router
use MVC\Router; // router
use Model\Usuario; // modelo

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface UsuariosControllerInterfaz {
    public static function crear(Router $router) : void;
    public static function verificacionActualizar(Router $router) : void;
    public static function quitar() : void;
    public static function actualizar(Router $router) : void;
    public static function eliminar(Router $router) : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DEL MODEL "USUARIOS"

class UsuariosController implements UsuariosControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de crear usuario
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    public static function crear(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Usuario::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Usuario
        
        $repassword = ''; // Inicializar variable    

        // Se crea una instancia de la clase
        // Por ahora esta vacia, se llenará hasta que se envien los datos por medio de POST
        $usuario = new Usuario();
        // vardump($usuario);

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // Se crea una instancia de la clase y se le pasa el arreglo POST como constructor
            // Ahora si se va a llenar
            $usuario = new Usuario($_POST);
            $usuario->Por = $autenticar['nombreusuario']; // para el historial y auditoria
            // vardump($usuario);

            // Se accede al metodo "validar" de la instancia usuario, valida no sea un usuario existente
            $errores = $usuario->validar(); // recibe el arreglo que retorna el metodo validar de la clase Usuario

            // Se accede al metodo "validarUser" de la instancia usuario, valida el nombre de usuario
            $errores = $usuario->validarUser();

            $email = $_POST['email'];
            // Se accede al metodo estatico "validarEmail" de la clase usuario, valida el email
            $errores = Usuario::validarEmail($email); // recibe el arreglo que retorna el metodo validar de la clase Usuario

            $repassword = $_POST['repassword'];
            // Se accede al metodo "validarPass" de la instancia usuario, valida las contraseñas
            $errores = $usuario->validarPass($repassword);

            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...
                
                // funcion para hashear contraseñas, sus parametros son la contraseña y el tipo de cifrado
                $passwordH = password_hash($usuario->Password, PASSWORD_DEFAULT);
                // Se reescribe la contraseña de texto plano por la hasheada
                $usuario->Password = $passwordH;
                
                // Se accede al metodo "crear" de la instancia usuario, guarda todo en la BD
                $resultado = $usuario->crear(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=10');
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
        $router->view('admin/usuarios/crear', [ // mandar llamar un metodo dentro de otro metodo
            'usuario' => $usuario,
            'errores' => $errores,
            'repassword' => $repassword
        ]);
    }

    // Metodo para mostrar la vista de verificacion para actualizar usuario
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    public static function verificacionActualizar(Router $router) : void{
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

        // Metodo estatico para consultar la BD y obtener al usuario con el id solicitado
        $usuario = Usuario::find($id); // recibe el objeto que retorna el metodo estatico find de la clase
        
        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($usuario)){
            header('Location: /admin');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Usuario::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Usuario

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // echo "<pre>";
            // var_dump($_POST); // es un arreglo asociativo (llave => valor)
            // echo "</pre>";

            $password = sanit($_POST['password']);

            // Funcion que verifica contraseñas, parametros: la contraseña introducida y el hash de la BD
            $autenticar = password_verify($password, $usuario->Password);

            // Id para identificar que usuario se va a actualizar
            $id = $usuario->Id;

            if($autenticar && $tiempo_transcurrido < 900){ // si contraseña y usuario coinciden y aun no caduca la sesion...
                // Al arreglo asoc de la sesion se le añade un nuevo valor, privilegio para actualizar usuario
                $_SESSION['actualizar'] = true;
                
                // Redirigir al usuario a la pagina de actualizar con ese id
                header('Location: /admin/usuarios/actualizar?id=' . $id);
                
            }
            else{
                $errores[] = "La contraseña es incorrecta";
            }
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/usuarios/verificacion-actualizar', [ // mandar llamar un metodo dentro de otro metodo
            'id' => $id,
            'usuario' => $usuario,
            'errores' => $errores
        ]);
    }

    // Metodo para mostrar la vista de quitar privilegio de actualizar usuario
    // (Static)
    public static function quitar() : void{
        // PARA QUITAR EL PRIVILEGIO DE ACTUALIZAR UN USUARIO SI SE PRESIONA VOLVER EN actualizar
        session_start();
        // Reiniciar la propiedad del arreglo asoc a false
        $_SESSION['actualizar'] = false;
        header('Location: /admin');
    }

    // Metodo para mostrar la vista de actualizar usuario
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    public static function actualizar(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // La funcion esta cargada en el archivo "app"
        $actualizar = autenticadoParaActualizar(); // la variable almacena lo que la funcion retorna

        // Si no está autenticado para actualizar... (el arreglo se retorno vacio de la funcion)
        if(empty($actualizar)){
            header('Location: /admin');
        }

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

        // Metodo estatico para consultar la BD y obtener el usuario con el id solicitado
        $usuario = Usuario::find($id); // recibe el objeto que retorna el metodo estatico find de la clase

        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($usuario)){
            header('Location: /admin');
        } 

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Usuario::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Usuario

        // Inicializar variables
        $contrasena = '';
        $repassword = '';

        // Inicializar arreglo, este se va a llenar con los valores de POST y se va a mandar al metodo sincronizar de la clase
        $argumentos = [];

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // vardump($usuario);
            // vardump($_POST);

            // Variables para mantener el valor en los boxes en caso de error
            $contrasena = $_POST['password'];
            $repassword = $_POST['repassword'];

            // Asignar los atributos (mapear para ver si cambio algo)
            $argumentos['User'] = $_POST['usuario'] ?? null; // si no esta presente (no se hizo ningun cambio)
            $argumentos['Email'] = $_POST['email'] ?? null;
            $argumentos['Password'] = $_POST['password'] ?? null;
            $argumentos['Por'] = $autenticar['nombreusuario']; // para el historial y auditoria
            // vardump($argumentos);

            // Si se cambio el nombre de usuario o el email...
            if($_POST['usuario'] !== $usuario->User || $_POST['email'] !== $usuario->Email){
                // Se accede al metodo "sincronizar" del objeto usuario, escribe los nuevos datos en el objeto usuario
                $usuario->sincronizar($argumentos);

                // Se accede al metodo "validarUser" de la instancia usuario, valida el nombre de usuario
                $errores = $usuario->validarUser();
                
                // Se accede al metodo "validar" de la instancia usuario, valida no sea un usuario existente
                $errores = $usuario->validar(); // recibe el arreglo que retorna el metodo validar de la clase Usuario
            }

            // Se accede al metodo "sincronizar" del objeto usuario, escribe los nuevos datos en el objeto usuario
            $usuario->sincronizar($argumentos);
            // vardump($usuario);

            // Se accede al metodo "validarPass" de la instancia usuario, valida las contraseñas
            $errores = $usuario->validarPass($repassword);

            if(empty($errores) && $tiempo_transcurrido < 900){ // si no hay errores y aun no caduca la sesion...
            
                // funcion para hashear contraseñas, sus parametros son la contraseña y el tipo de cifrado
                $passwordH = password_hash($usuario->Password, PASSWORD_DEFAULT);
                // Se reescribe la contraseña de texto plano por la hasheada
                $usuario->Password = $passwordH;
                
                // Se accede al metodo "actualizar" de la instancia usuario, guarda cambios en la BD
                $resultado = $usuario->actualizar(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se envia a la BD...
                    // echo "Enviado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=11');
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
        $router->view('admin/usuarios/actualizar', [ // mandar llamar un metodo dentro de otro metodo
            'id' => $id,
            'usuario' => $usuario,
            'errores' => $errores,
            'repassword' => $repassword,
            'contrasena' => $contrasena
        ]);
    }

    // Metodo para mostrar la vista de verificacion para eliminar usuario
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    public static function eliminar(Router $router) : void{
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

        // Metodo estatico para consultar la BD y obtener el usuario con el id solicitado
        $usuario = Usuario::find($id); // recibe el objeto que retorna el metodo estatico find de la clase
        
        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($usuario)){
            header('Location: /admin');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Usuario::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Usuario

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // echo "<pre>";
            // var_dump($_POST); // es un arreglo asociativo (llave => valor)
            // echo "</pre>";
            
            $password = sanit($_POST['password']);

            // Funcion que verifica contraseñas, parametros la contraseña introducida y el hash de la BD
            $autenticado = password_verify($password, $usuario->Password);

            // Id para identificar que usuario se va a actualizar
            $id = $usuario->Id;

            if($autenticado && $tiempo_transcurrido < 900){ // si contraseña  coincide y aun no caduca la sesion...

                // Para el historial y auditoria ************************************************************************
                // Asignar los atributos (mapear para ver si cambio algo)
                $argumentos = [];
                $argumentos['Por'] = $autenticar['nombreusuario'];
         
                // Se accede al metodo "sincronizar" del objeto usuario, escribe los nuevos datos en el objeto usuario
                $usuario->sincronizar($argumentos);
                // vardump($usuario);

                // Se accede al metodo "actualizar" de la instancia usuario, guarda cambios en la BD
                $usuario->actualizar();
                // Para el historial y auditoria ************************************************************************
        
                // Se accede al metodo "eliminar" del objeto usuario, elimina el registro
                $resultado = $usuario->eliminar(); // la variable almacena lo que el metodo retorna

                if($resultado){ // si todo está correcto y se elimina de la BD...
                    // echo "Eliminado";
                    // ... redirige al usuario a la pagina de admin principal
                    // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                    header('Location: /admin?operacion=12');
                }
                if(!$resultado){
                    // Si no, error
                    header('Location: /admin?operacion=13');
                }
            }else{
                $errores[] = "La contraseña es incorrecta";
            }
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('admin/usuarios/eliminar', [ // mandar llamar un metodo dentro de otro metodo
            'id' => $id,
            'usuario' => $usuario,
            'errores' => $errores
        ]);
    }
}
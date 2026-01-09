<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar el modelo, clase y router
use MVC\Router; // router
use Model\Usuario; // modelo
use PHPMailer\PHPMailer\PHPMailer; // importar la clase de la libreria instalada video 418

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface LoginControllerInterfaz {
    public static function login(Router $router) : void;
    public static function restablecer(Router $router) : void;
    public static function logout() : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR PARA LA AUTENTICACION DE USUARIOS LOGIN Y CERRAR SESION

class LoginController implements LoginControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de login
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function login(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todos los usuarios
        $usuario = Usuario::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($usuario);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Usuario::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Usuario
        
        // Variable para saber si desplegar o no despues de restablecer
        $desplegar = true;

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // echo "<pre>";
            // var_dump($_POST); // es un arreglo asociativo (llave => valor)
            // echo "</pre>";
            
            $user = sanit($_POST['usuario']);
            $password = sanit($_POST['password']); // el name del input HTML

            // Iterar para ver si coincide el usuario con alguno de la BD
            foreach($usuario as $usuarioIndividual){
                if($user === $usuarioIndividual->User){ // Si hay un match...
                    // Funcion que verifica contraseñas, parametros: la contraseña introducida y el hash de la BD
                    $autenticar = password_verify($password, $usuarioIndividual->Password);
                    if($autenticar){ // si contraseña y usuario coinciden...
                        // Funcion para arrancar una sesion
                        session_start();
                        // Llenar el arreglo de la sesion video 327
                        // Superglobal $_SESSION es un arreglo assoc vacio que se puede llenar con los datos que se requiera (llave => valor)
                        $_SESSION['login'] = true;
                        $_SESSION['user'] = $usuarioIndividual->User;
                        $_SESSION["ultimoAcceso"] = date("Y-m-d H:i:s"); // para el logout despues de 15 minutos
                        
                        // Redirigir al usuario a la pagina de administrador
                        header('Location: /admin');
                    }
                }
            }

            // Si no hubo match o la contraseña fue incorrecta...
            $errores[] = "El usuario o contraseña son incorrectos";
            $desplegar = false;
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // Mensaje de aviso si se envio el mail de restablecer
        // Saca el valor de la url cuando la operacion es exitosa
        // ?? null: si la propiedad operacion del arreglo asoc $_GET existe, asignala a la variable "sent"
        // ?? null es para la primera vez que se entra a la pagina de contacto o si no se realiza ninguna envio
        // ?? null ve que no existe y la vuelve null
        $sent = $_GET['sent'] ?? null;

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('login/login', [ // mandar llamar un metodo dentro de otro metodo
            'errores' => $errores,
            'sent' => $sent,
            'desplegar' => $desplegar
        ]);
    }

    // Metodo para mostrar la vista de restablecer
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function restablecer(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todos los usuarios
        $usuario = Usuario::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($usuario);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // CONTROLADOR ACCEDE AL MODELO
        
        // Arreglo con mensajes de error al no llenar bien el formulario
        $errores = Usuario::errores(); // recibe el arreglo que retorna el metodo estatico errores de la clase Usuario

        // Inicializar la variable
        $email = '';
        
        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            // echo "<pre>";
            // var_dump($_POST); // es un arreglo asociativo (llave => valor)
            // echo "</pre>";
            
            $email = sanit($_POST['email']);

            // Se accede al metodo estatico "validarEmail" de la clase usuario, valida el email
            $errores = Usuario::validarEmail($email); // recibe el arreglo que retorna el metodo validar de la clase Usuario

            if(empty($errores)){ // si no hay errores...
                // Iterar para ver si coincide el usuario con alguno de la BD
                foreach($usuario as $usuarioIndividual){
                    if($email === $usuarioIndividual->Email){ // Si hay un match...
                        // Crear la conexion a la BD
                        $db = conectar(); // la variable almacena lo que la funcion retorna

                        // PARA OBTENER EL USUARIO CON ESE MAIL
                        $query = "SELECT * FROM usuarios WHERE Email = '$email'";
                        // $resultado = $db->query($query);

                        // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
                        $stmt = $db->prepare($query);
                        $stmt->execute();
                        $resultado = $stmt->get_result();
                        while($registro = $resultado->fetch_assoc()){ 
                            // Obtener el nombre del usuario dueño de ese email
                            $id = $registro['Id'];
                            $usuario = $registro['User'];
                            $password = $registro['Password'];
                            $creado = $registro['Creado'];
                            $por = $registro['Por'];
                            $email = $registro['Email'];
                        }

                        $stmt->close();
                        
                        //GENERAR NUEVA CONTRASEÑA
                        
                        // Crear una contraseña aleatoria
                        $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                        $longpalabra = 8;
                        for($pass = '', $n = strlen($caracteres) - 1; strlen($pass) < $longpalabra;){
                          $x = rand(0, $n);
                          $pass .= $caracteres[$x];
                        }
                        // vardump($pass);
                        
                        // funcion para hashear contraseñas, sus parametros son la contraseña y el tipo de cifrado
                        $passwordH = password_hash($pass, PASSWORD_DEFAULT);
                    
                        // Insertar en la BD
                        $query = "UPDATE usuarios SET User = '$usuario', Password = '$passwordH', Creado = '$creado', Por = '$por', Email = '$email' WHERE Id = $id";
                        // echo $query; 
                        // Realiza la consulta en la BD
                        // $resultado = mysqli_query($db, $query);
                        
                        // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
                        $stmt = $db->prepare($query);
                        $stmt->execute();
                        // vardump($stmt);
                        // Si ese valor es 0 o 1 es que se hizo correctamente, 0 es ningun cambio
                        if($stmt->affected_rows >= 0){
                            $resultado = true;
                        }else{
                            $resultado = false;
                        }
                        $stmt->close();
                        
                        if($resultado){
                            //CORREO
                        
                            // Se crea una instancia de la clase PHP Mailer
                            $mail = new PHPMailer();
                            // vardump($mail);
                
                            // Configurar protocolo SMTP (Simple Mail Transfer Protocol)
                            // Informacion del proveedor de hosting y mi dominio
                            $mail->isSMTP(); //metodos del objeto
                            $mail->SMTPDebug = 0;
                            $mail->Host = 'tapia-inmobiliaria.com';
                            $mail->Port = '465'; //465 en hosting
                            $mail->SMTPAuth = true;
                            $mail->Username = 'administracion@tapia-inmobiliaria.com';
                            $mail->Password = 'Vamospats1';
                            $mail->SMTPSecure = 'ssl'; // Transport Layer Security
                
                            // Configurar el contenido del email
                            $mail->setFrom('administracion@tapia-inmobiliaria.com', 'Administración Tapia Inmobiliaria');
                            $mail->addReplyTo('administracion@tapia-inmobiliaria.com', 'Administración Tapia Inmobiliaria');
                            $mail->addAddress($email, $usuario);
                            $mail->Subject = 'Restablecer Contraseña de Usuario';
                
                            // Habilitar HTML
                            $mail->isHTML(true);
                            $mail->CharSet = 'UTF-8';
                
                            // Definir el contenido (concatenando)
                            $contenido = '<html>'; 
                            $contenido .= '<p style="font-size: 1.5rem; font-weight: bold; color: #71B100;">Su contraseña de usuario ha sido restablecida exitosamente</p>'; 
                            $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Hola ' . $usuario . '.</p>'; 
                            $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Lamentamos que hayas olvidado tu contraseña original, la hemos restablecido exitosamente y ya puedes volver a acceder a la página de administración en tapia-inmobiliaria.com/login</p>';  
                            $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Nueva Contraseña: <span style="font-size: 1.3rem; color: #E08709; font-weight: normal">' . $pass . '</span></p>';
                            $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Le recordamos que puede cambiar la contraseña que le hemos proporcionado por una nueva pulsando en la opción de "Actualizar" de su usuario en la sección de Usuarios Administrativos, dentro de la página de administración.</p>';  
                            $contenido .= '</html>';
                            
                            // Agregar el contendio
                            $mail->Body = $contenido;
                            $mail->AltBody = 'No es posible visualizar el contenido, favor de usar una aplicación de correo electronico que soporte HTML'; // Contenido alt cuando el lector de email no soporta HTML
                            
                            // Enviar el email
                            // El metodo retorna true o false
                            if($mail->send()){
                                // echo "Mensaje Enviado";
                                header('Location: /login?sent=true');
                            }else{
                                // echo "Mensaje Fallido";
                                header('Location: /login?sent=false');
                            }
                        }else{
                            // echo "Contraseña no cambiada";
                            header('Location: /login?sent=false');
                        }
                    }
                }
                // Si no hubo match o la contraseña fue incorrecta...
                $errores[] = "El email introducido no está asociado a ningun usuario existente, intenta nuevamente";
            }
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('login/restablecer', [ // mandar llamar un metodo dentro de otro metodo
            'errores' => $errores,
            'email' => $email
        ]);
    }

    // Metodo para mostrar la vista de logout
    // (Static)
    // El metodo no retorna nada
    public static function logout() : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        session_start();
        // Reiniciar el arreglo asoc a vacio
        $_SESSION = [];
        header('Location: /');
    }
}
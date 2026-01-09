<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar las clases, modelos y router
use MVC\Router; // router
use Model\Propiedad; // modelo
use Model\Blog; // modelo
use Model\Testimonio; // modelo
use PHPMailer\PHPMailer\PHPMailer; // importar la clase de la libreria instalada video 418

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface PaginasControllerInterfaz {
    public static function index(Router $router) : void;
    public static function anuncio(Router $router) : void;
    public static function anuncios(Router $router) : void;
    public static function avisolegal(Router $router) : void;
    public static function blog(Router $router) : void;
    public static function contacto(Router $router) : void;
    public static function entrada(Router $router) : void;
    public static function nosotros(Router $router) : void;
    public static function privacidad(Router $router) : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DE LAS PAGINAS A LAS QUE EL USUARIO COMUN TIENE ACCESO

class PaginasController implements PaginasControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de la pagina de inicio
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function index(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener un determinado numero de registros de las propiedades
        $propiedad = Propiedad::some(3); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($propiedad);
        
        // Metodo estatico para consultar la BD y obtener un determinado numero de registros de las entradas de blog
        $blog = Blog::some(3); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($blog);

        // Metodo estatico para consultar la BD y obtener un determinado numero de registros de los testimonios
        $testimonio = Testimonio::some(1); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($testimonio);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        $inicio = true; // para agregar el fondo de la pagina de inicio

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/index', [ // mandar llamar un metodo dentro de otro metodo
            'inicio' => $inicio,
            'propiedad' => $propiedad,
            'blog' => $blog, 
            'testimonio' => $testimonio 
        ]);
    }
    
    // Metodo para mostrar la vista de una propiedad individual en frontend
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function anuncio(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // Primero que nada, validar si el id de la url es un id valido (numero)
        $id = $_GET['id'] ?? null; // ?? es null si no se le pasa un id
        // Si el id no es null...
        if(!is_null($id)){
            // La funcion esta cargada en el archivo "app"
            validarID($id);
        }else{
            // Si es null...
            header('Location: /');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener la propiedad con el id solicitado
        $propiedad = Propiedad::find($id); // recibe el objeto que retorna el metodo estatico find de la clase

        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($propiedad)){
            header('Location: /');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/anuncio-propiedad', [ // mandar llamar un metodo dentro de otro metodo
            'propiedad' => $propiedad 
        ]);
    }

    // Metodo para mostrar la vista anuncios
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function anuncios(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO
        
        // Metodo estatico para consultar la BD y obtener todas las propiedades
        $propiedad = Propiedad::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($propiedad);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/anuncios', [ // mandar llamar un metodo dentro de otro metodo
            'propiedad' => $propiedad 
        ]);
    }

    // Metodo para mostrar la vista de aviso legal
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function avisolegal(Router $router) : void{
        // vardump($router);

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/aviso-legal', []); // mandar llamar un metodo dentro de otro metodo
    }

    // Metodo para mostrar la vista de blog
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function blog(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todas las entradas de blog
        $blog = Blog::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($blog);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/blog', [ // mandar llamar un metodo dentro de otro metodo
            'blog' => $blog 
        ]);
    }

    // Metodo para mostrar la vista de contacto
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function contacto(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // Envio de formulario y procesamiento de datos VIDEO 300
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $respuestas = $_POST;

            if($respuestas['cantidad'] === ""){
                $respuestas['cantidad'] = "Sin especificar";
            }
            // vardump($respuestas);

            // ENVIO DE EMAILS (video 418)

            // EN HOSTING

            // // CORREO PARA LA EMPRESA
    
            // // Se crea una instancia de la clase PHP Mailer
            // $mail = new PHPMailer();
            // // vardump($mail);

            // // Configurar protocolo SMTP (Simple Mail Transfer Protocol)
            // // Informacion de la pagina de hosting y mi dominio
            // $mail->isSMTP(); //metodos del objeto
            // $mail->SMTPDebug = 0;
            // $mail->Host = 'tapia-inmobiliaria.com';
            // $mail->Port = '465'; //465 en hosting
            // $mail->SMTPAuth = true;
            // $mail->Username = 'asesores@tapia-inmobiliaria.com';
            // $mail->Password = 'Vamospats1';
            // $mail->SMTPSecure = 'ssl'; // Transport Layer Security

            // // Configurar el contenido del email
            // $mail->setFrom($respuestas['email'], $respuestas['nombreapellido']);
            // $mail->addReplyTo($respuestas['email'], $respuestas['nombreapellido']);
            // $mail->addAddress('asesores@tapia-inmobiliaria.com', 'Asesores Tapia Inmobiliaria');
            // $mail->Subject = 'Nuevo Cliente';

            // // Habilitar HTML
            // $mail->isHTML(true);
            // $mail->CharSet = 'UTF-8';

            // // Definir el contenido (concatenando)
            // $contenido = '<html>'; 
            // $contenido .= '<p style="font-size: 2rem; font-weight: bold; color: #71B100;">Información del cliente:</p>'; 
            // $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Nombre: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['nombreapellido'] . '</span></p>'; 
            // $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Email: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['email'] . '</span></p>';  
            // $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Servicio solicitado: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['opcion'] . '</span></p>'; 
            // $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Mensaje: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['mensaje'] . '</span></p>';
            // if(is_numeric($respuestas['cantidad'])){
            //     $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Precio o Presupuesto: <span style="font-size: 1.3rem; color: #000000;">$' . number_format($respuestas['cantidad'], 2) . '</span></p>';
            // }else{
            //     $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Precio o Presupuesto: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['cantidad'] . '</span></p>';
            // }
            // $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Forma de contacto preferida: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['contacto'] . '</span></p>';
            // if($respuestas['contacto'] === 'Telefono'){
            //     $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Número: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['telefono'] . '</span></p>';
            //     $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Dia: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['fecha'] . '</span></p>';
            //     $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Hora: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['hora'] . '</span></p>';
            // }   
            // $contenido .= '</html>';
            
            // // Agregar el contendio
            // $mail->Body = $contenido;
            // $mail->AltBody = 'No es posible visualizar el contenido, favor de usar una aplicación de correo electronico que soporte HTML'; // Contenido alt cuando el lector de email no soporta HTML
            
            // // CORREO PARA EL CLIENTE
            
            // // Se crea una instancia de la clase PHP Mailer
            // $mail2 = new PHPMailer();
            // // vardump($mail);

            // // Configurar protocolo SMTP (Simple Mail Transfer Protocol)
            // // Informacion de la pagina mailtrap.io donde hice mi cuenta
            // $mail2->isSMTP(); //metodos del objeto
            // $mail2->SMTPDebug = 0;
            // $mail2->Host = 'tapia-inmobiliaria.com';
            // $mail2->Port = '465'; //465 en hosting
            // $mail2->SMTPAuth = true;
            // $mail2->Username = 'asesores@tapia-inmobiliaria.com';
            // $mail2->Password = 'Vamospats1';
            // $mail2->SMTPSecure = 'ssl'; // Transport Layer Security

            // // Configurar el contenido del email
            // $mail2->setFrom('asesores@tapia-inmobiliaria.com', 'Asesores Tapia Inmobiliaria');
            // $mail2->addReplyTo('asesores@tapia-inmobiliaria.com', 'Asesores Tapia Inmobiliaria');
            // $mail2->addAddress($respuestas['email'], $respuestas['nombreapellido']);
            // $mail2->Subject = 'Confirmación de contacto';

            // // Habilitar HTML
            // $mail2->isHTML(true);
            // $mail2->CharSet = 'UTF-8';

            // // Definir el contenido (concatenando)
            // $contenido = '<html>'; 
            // $contenido .= '<p style="font-size: 1.5rem; font-weight: bold; color: #71B100;">¡Gracias por contactarnos!</p>'; 
            // $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Hola ' . $respuestas['nombreapellido'] . '.</p>'; 
            // $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Hemos recibido tus datos exitosamente, un asesor se pondrá en contacto muy pronto para atender tu solicitud.</p>';  
            // $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Si tienes alguna duda adicional no dudes en responder éste correo electrónico o llamanos al (+52 771-345-23-21).</p>';
            // $contenido .= '<p style="font-weight: normal; font-size: 1rem; color: #000000;">Nos vemos pronto :)</p>';  
            // $contenido .= '</html>';
            
            // // Agregar el contendio
            // $mail2->Body = $contenido;
            // $mail2->AltBody = 'No es posible visualizar el contenido, favor de usar una aplicación de correo electronico que soporte HTML'; // Contenido alt cuando el lector de email no soporta HTML

            // // Enviar el email
            // // El metodo retorna true o false
            // if($mail->send() && $mail2->send()){
            //     // echo "Mensaje Enviado";
            //     header('Location: /contacto?sent=true');
            // }else{
            //     // echo "Mensaje Fallido";
            //     header('Location: /contacto?sent=false');
            // }
    
            // Se crea una instancia de la clase PHP Mailer
            $mail = new PHPMailer();
            // vardump($mail);

            // Configurar protocolo SMTP (Simple Mail Transfer Protocol)
            // Informacion de la pagina mailtrap.io donde hice mi cuenta
            $mail->isSMTP(); //metodos del objeto
            $mail->Host = 'smtp.mailtrap.io';
            $mail->SMTPAuth = true;
            $mail->Username = 'd33bcdf9025e92';
            $mail->Password = '3777961e19e25d';
            $mail->SMTPSecure = 'tls'; // Transport Layer Security
            $mail->Port = '2525'; //465 en hosting

            // Configurar el contenido del email
            $mail->setFrom($respuestas['email'], $respuestas['nombreapellido']);
            $mail->addAddress('tapiainmobiliaria@gmail.com', 'Tapia Inmobiliaria');
            $mail->Subject = 'Nuevo Cliente';

            // Habilitar HTML
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';

            // Definir el contenido (concatenando)
            $contenido = '<html>'; 
            $contenido .= '<p style="font-size: 2rem; font-weight: bold; color: #71B100;">Información del cliente:</p>'; 
            $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Nombre: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['nombreapellido'] . '</span></p>'; 
            $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Email: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['email'] . '</span></p>';  
            $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Servicio solicitado: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['opcion'] . '</span></p>'; 
            $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Mensaje: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['mensaje'] . '</span></p>';
            if(is_numeric($respuestas['cantidad'])){
                $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Precio o Presupuesto: <span style="font-size: 1.3rem; color: #000000;">$' . number_format($respuestas['cantidad'], 2) . '</span></p>';
            }else{
                $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Precio o Presupuesto: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['cantidad'] . '</span></p>';
            }
            $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Forma de contacto preferida: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['contacto'] . '</span></p>';
            if($respuestas['contacto'] === 'Telefono'){
                $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Número: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['telefono'] . '</span></p>';
                $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Dia: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['fecha'] . '</span></p>';
                $contenido .= '<p style="font-weight: bold; font-size: 1.3rem; color: #E08709;">Hora: <span style="font-size: 1.3rem; color: #000000;">' . $respuestas['hora'] . '</span></p>';
            }   
            $contenido .= '</html>';
            
            // Agregar el contendio
            $mail->Body = $contenido;
            $mail->AltBody = 'Texto alt sin html'; // Contenido alt cuando el lector de email no soporta HTML

            // Enviar el email
            // El metodo retorna true o false
            if($mail->send()){
                // echo "Mensaje Enviado";
                header('Location: /contacto?sent=true');
            }else{
                // echo "Mensaje Fallido";
                header('Location: /contacto?sent=false');
            }
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // Mensaje de aviso si se envio el mail
        // Saca el valor de la url cuando la operacion es exitosa
        // ?? null: si la propiedad operacion del arreglo asoc $_GET existe, asignala a la variable "sent"
        // ?? null es para la primera vez que se entra a la pagina de contacto o si no se realiza ninguna envio
        // ?? null ve que no existe y la vuelve null
        $sent = $_GET['sent'] ?? null;

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/contacto', [ // mandar llamar un metodo dentro de otro metodo
             'sent' => $sent
        ]);
    }

    // Metodo para mostrar la vista de cada entrada de blog individual
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function entrada(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // Primero que nada, validar si el id de la url es un id valido (numero)
        $id = $_GET['id'] ?? null; // ?? es null si no se le pasa un id
        // Si el id no es null...
        if(!is_null($id)){
            // La funcion esta cargada en el archivo "app"
            validarID($id);
        }else{
            // Si es null...
            header('Location: /');
        }

        // /////////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener la entrada con el id solicitado
        $blog = Blog::find($id); // recibe el objeto que retorna el metodo estatico find de la clase

        // Validar que exista un registro, si se devolvio un null no existe
        if(is_null($blog)){
            header('Location: /');
        }

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/entrada-de-blog', [ // mandar llamar un metodo dentro de otro metodo
            'blog' => $blog 
        ]);
    }

    // Metodo para mostrar la vista de nosotros
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function nosotros(Router $router) : void{
        // vardump($router);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR ACCEDE AL MODELO

        // Metodo estatico para consultar la BD y obtener todos los testimonios
        $testimonio = Testimonio::all(); // recibe el arreglo que retorna el metodo estatico all de la clase
        // vardump($testimonio);

        // ////////////////////////////////////////////////////////////////////////////////////////////////////

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/nosotros', [ // mandar llamar un metodo dentro de otro metodo
            'testimonio' => $testimonio
        ]); 
    }

    // Metodo para mostrar la vista de privacidad
    // (Static)
    // Toma de parametro la instancia $router de public/index.php con todos sus datos
    // El metodo no retorna nada
    public static function privacidad(Router $router) : void{
        // vardump($router);

        // CONTROLADOR PASA LOS DATOS A LA VISTA

        // Se accede al metodo "view" del objeto router, muestra la vista
        // Su parametro es la ruta/nombre de la vista que se quiere mostrar y los datos en forma de array asoc
        $router->view('paginas/privacidad', []); // mandar llamar un metodo dentro de otro metodo
    }
}
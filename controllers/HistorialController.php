<?php

namespace Controllers; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// Importar el modelo
use Model\Historial; // modelo

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface HistorialControllerInterfaz {
    public static function eliminar() : void;
}

// ESTE ARCHIVO ES UNA CLASE, UN CONTROLADOR, TODOS LOS CONTROLADORES TIENEN UN MODELO ASOCIADO A ELLOS
// ESTE EL CONTROLADOR DEL MODEL "HISTORIAL"

class HistorialController implements HistorialControllerInterfaz{
    // MÉTODOS *************************************************************************

    // Metodo para mostrar la vista de eliminar historial
    // (Static)
    // El metodo no retorna nada
    public static function eliminar() : void{

        // La autenticacion esta en este template para no repetir codigo
        // constante definida en app.php
        include TEMPLATES_URL . "/autenticacion.php";

        // /////////////////////////////////////////////////////////////////////////////////////////////////////////
        
        // Envio de formulario y para eliminacion de registros VIDEO 317
        // Si el metodo de envio es post...
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            
            $tipo = $_POST['tipo'];

            // Comprobar que sea un tipo real y no mamadas
            // La funcion esta cargada en el archivo "app"
            $validotipo = validarValue($tipo);

            // Si ambas validaciones son true
            if($validotipo){ 
                // eliminar propiedad
                if($tipo === 'historial' && $tiempo_transcurrido < 900){
                    // Parametros para el metodo
                    $usuario = $autenticar['nombreusuario'];
                    $fecha = date('Y,m,d');
                    $hora = date('H:i:s');

                    // CONTROLADOR ACCEDE AL MODELO

                    // Se accede al metodo estatico "eliminar" de la clase historial, elimina todos los registros, recibe de parametro el nombre del usuario que esta en sesion y la fecha
                    $resultado = Historial::eliminarHistorial($usuario, $fecha, $hora); // la variable almacena lo que el metodo retorna

                    if($resultado){ // si todo está correcto y se elimina de la BD...
                        // echo "Eliminado";
                        // ... redirige al usuario a la pagina de admin principal
                        // ... genera un mensaje que la pagina de admin sacará de la url por medio de $_GET
                        header('Location: /admin?operacion=17');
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
<?php

// ESTE ARCHIVO ES UNA CLASE QUE HEREDA DE LA PRINCIPAL

namespace Model; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

class Historial extends ClasePrincipal implements ClasePrincipalInterfaz{
    // Array para sanitizar, dinamico de cada clase hija
    // Aqui tiene esta forma
    protected static $columnas = ['Id', 'User', 'Accion', 'Descripcion', 'Fecha', 'Hora'];
    
    // Para los querys dinamicos en cada clase
    // Aqui es "auditoria"
    protected static $tabla = 'auditoria';

    // Crear las propiedades (atributos) de esta clase
    public $Id;
    public $User;
    public $Accion;
    public $Descripcion;
    public $Fecha;
    public $Hora;

    // ESTA CLASE NO TIENE CONSTRUCTOR

    // MÉTODOS *************************************************************************

    // Polimorfismo, esta clase hija tiene estos metodos que no existen en el padre ni en la interfaz, es valido

    // (READ) ++++++++++++++++++++++++++++++++++++++++++++++++++++

    // Listar solo determinada cantidad de registros dependiendo la fecha
    // Su parametro es la fecha de la que se quieren los registros
    // Lor registros se listan de forma descendente
    // (Static) y usa los metodos consultarSQL y crearObjeto
    public static function porFecha(string $fecha) : array{ // el metodo retorna un array
        // self::tabla es el valor que tiene esa variable aqui
        $query = "SELECT * FROM " . self::$tabla . " WHERE Fecha = '$fecha' ORDER BY Id DESC ";
        // Se llama al metodo estatico consultarSQL que recibe la consulta como parametro
        // Y la variable almacena lo que la funcion retorna (arreglo de objetos)
        $resultado = self::consultarSQL($query); // mandar llamar un metodo dentro de otro metodo
        
        return $resultado; // retorna el array
    }    

    // (DELETE) ++++++++++++++++++++++++++++++++++++++++++++++++++

    // Eliminar el historial, recibe de parametro strings (el nombre del usuario en sesion, la fecha y hora)
    // (Static)
    public static function eliminarHistorial(string $usuario, string $fecha, string $hora) : bool{ // el metodo retorna un bool
        // Eliminar registros
        // self::tabla es el valor que tiene esa variable aqui 
        $query = "DELETE FROM " . self::$tabla . "";
        // vardump($query);
        // Se accede al metodo "query" de la instancia DB que recibe la consulta como parametro, guarda en la BD
        // $resultado = self::$DB->query($query);

        // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
        $stmt = self::$DB->prepare($query);
        $stmt->execute();
        // vardump($stmt);
        // Si ese valor es mayor a 0, significa que la eliminacion fue correcta
        if($stmt->affected_rows > 0){
            $resultado = true;
        }else{
            $resultado = false;
        }
        $stmt->close();

        // Crear registro de eliminacion de historial en auditoria
        // Insertar en la BD
        $query = "INSERT INTO auditoria (User, Accion, Descripcion, Fecha, Hora) VALUES ('$usuario', 'ELIMINACIÓN | Historial', 'Eliminación de Historial', '$fecha', '$hora')";
        // vardump($query);
        // Se accede al metodo "query" de la instancia DB que recibe la consulta como parametro, guarda en la BD
        // self::$DB->query($query);

        // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
        $stmt = self::$DB->prepare($query);
        $stmt->execute();
        // vardump($stmt);
        // Si ese valor es mayor a 0, significa que la insercion fue correcta
        if($stmt->affected_rows > 0){
            $resultado = true;
        }else{
            $resultado = false;
        }
        $stmt->close();

        return $resultado; // retorna el bool
    }
}
<?php

// ESTE ARCHIVO ES UNA CLASE QUE HEREDA DE LA PRINCIPAL

namespace Model; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

class Usuario extends ClasePrincipal implements ClasePrincipalInterfaz{
    // Array para sanitizar, dinamico de cada clase hija
    // Aqui tiene esta forma
    protected static $columnas = ['Id', 'User', 'Password', 'Creado', 'Por', 'Email'];
    
    // Para los querys dinamicos en cada clase
    // Aqui es "usuarios"
    protected static $tabla = 'usuarios';

    // Crear las propiedades (atributos) de esta clase
    public $Id;
    public $User;
    public $Password;
    public $Creado;
    public $Por; // para el historial y auditoria
    public $Email;

    // CONSTRUCTOR
    public function __construct(array $argumentos = []) // recibe de parametro el arreglo POST de cuando se envie el formulario, si no recibe nada (no está en la pagina de crear o actualizar) se inicializa el arreglo vacio para que los metodos estaticos de READ puedan usar la clase
    {
        // ?? por si no existe esa posicion, sea un string vacio o null
        $this->Id = $argumentos['id'] ?? null; // este siempre va a ser null porque no existe ese valor en el form, lo asigna la base de datos
        $this->User = $argumentos['usuario'] ?? ''; // la posicion del array son los names de los inputs en el form
        $this->Password = $argumentos['password'] ?? '';
        $this->Creado = date('Y,m,d');
        $this->Por = $argumentos['por'] ?? ''; // para el historial y auditoria
        $this->Email = $argumentos['email'] ?? ''; // para el historial y auditoria
    }

    // MÉTODOS *************************************************************************

    // Polimorfismo, modifica los metodos heredados

    // Metodo para validar que los campos del formulario se hayan llenado correctamente
    public function validar() : array{ // el metodo retorna un array

        // Metodo estatico para consultar la BD y obtener todos los usuarios
        $usuario = self::all();
        foreach($usuario as $usuarioIndividual){
            if($this->User === $usuarioIndividual->User){ // compara el nombre introducido con los existentes
                self::$errores[] = "El nombre de usuario ya existe, ingresa uno diferente";
            }
        }
        foreach($usuario as $usuarioIndividual){
            if($this->Email === $usuarioIndividual->Email){ // compara el nombre introducido con los existentes
                self::$errores[] = "El email ya está asociado a otro usuario, ingresa uno diferente";
            }
        }

        return self::$errores; // retorna el array
    }

    // Listar solo determinada cantidad de registros, este metodo es heredado pero aqui se sobreescribe para que el orden sea ascendente
    // Su parametro es la cantidad de registros que se quieren
    // (Static)
    public static function some(int $cantidad) : array{ // el metodo retorna un array
        // self::tabla es el valor que tiene esa variable aqui
        $query = "SELECT * FROM " . self::$tabla . " ORDER BY Id ASC LIMIT $cantidad";
        // Se llama al metodo estatico consultarSQL que recibe la consulta como parametro
        // Y la variable almacena lo que la funcion retorna (arreglo de objetos)
        $resultado = self::consultarSQL($query); // mandar llamar un metodo dentro de otro metodo
        
        return $resultado; // retorna el array
    }

    // Listar todos los registros, este metodo es heredado pero aqui se sobreescribe para que el orden sea ascendente
    // (Static)
    public static function all() : array{ // el metodo retorna un array
        // self::tabla es el valor que tiene esa variable aqui
        $query = "SELECT * FROM " . self::$tabla . " ORDER BY Id ASC";
        // Se llama al metodo estatico que recibe la consulta como parametro
        // Y la variable almacena lo que la funcion retorna (arreglo de objetos)
        $resultado = self::consultarSQL($query); // mandar llamar un metodo dentro de otro metodo
        
        return $resultado; // retorna el array
    }

    // Polimorfismo, esta clase hija tiene estos metodos que no existen en el padre ni en la interfaz, es valido

    // Metodo para validar que el nombre de usuario tenga la longitud y caracteres correctos
    public function validarUser() : array{ // el metodo retorna un array
        if(strlen($this->User) < 5){
            self::$errores[] = "Ingresa un nombre de usuario válido (5 caracteres min.)";
        }
        // Si encuentra un caracter diferente
        if(strlen($this->User) >= 5 && preg_match("/[\W]/", $this->User)){ // solo caracteres alfanuméricos sin espacios
            self::$errores[] = "Ingresa un nombre de usuario válido (sólo letras y/o números, sin espacios)";
        }
        
        return self::$errores; // retorna el array
    }

    // Metodo para validar que la contraseña tenga la longitud correcta y las contraseñas sean iguales
    // Su parametro es la contraseña repetida
    public function validarPass(string $variable) : array{
        if(strlen($this->Password) < 5){ 
            self::$errores[] = "Ingresa una contraseña válida (5 caracteres min.)";
        }
        if(strlen($this->Password) >= 5 && $this->Password !== $variable){ // si las contraseñas no son iguales
            self::$errores[] = "Las contraseñas deben coincidir";
        }

        return self::$errores; // retorna el array
    }

    // Metodo para validar el email en pagina restablecer
    // Su parametro es el email
    // (Static)
    public static function validarEmail(string $email) : array{ // el metodo retorna un array
        // Validar campos
        if(!preg_match("/^[-\w.%+]{1,64}@(?:[A-Z0-9-]{1,63}\.){1,125}[A-Z]{3,63}$/i", $email)){ // expresion regular para correos
            self::$errores[] = "Ingresa un email válido";
        }

        return self::$errores; // retorna el array
    }
}
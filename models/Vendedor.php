<?php

// ESTE ARCHIVO ES UNA CLASE QUE HEREDA DE LA PRINCIPAL

namespace Model; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

class Vendedor extends ClasePrincipal implements ClasePrincipalInterfaz{
    // Array para sanitizar, dinamico de cada clase hija
    // Aqui tiene esta forma
    protected static $columnas = ['Id', 'Nombre', 'ApellidoP', 'ApellidoM', 'Telefono', 'Direccion', 'Genero', 'FechaNac', 'Edad', 'Por'];
    
    // Para los querys dinamicos en cada clase
    // Aqui es "vendedores"
    protected static $tabla = 'vendedores';

    // Crear las propiedades (atributos) de esta clase
    public $Id;
    public $Nombre;
    public $ApellidoP;
    public $ApellidoM;
    public $Telefono;
    public $Direccion;
    public $Genero;
    public $FechaNac;
    public $Edad;
    public $Por; // para el historial y auditoria

    // CONSTRUCTOR
    public function __construct(array $argumentos = []) // recibe de parametro el arreglo POST de cuando se envie el formulario, si no recibe nada (no está en la pagina de crear o actualizar) se inicializa el arreglo vacio para que los metodos estaticos de READ puedan usar la clase
    {
        // ?? por si no existe esa posicion, sea un string vacio o null
        $this->Id = $argumentos['id'] ?? null; // este siempre va a ser null porque no existe ese valor en el form, lo asigna la base de datos
        $this->Nombre = $argumentos['nombre'] ?? ''; // la posicion del array son los names de los inputs en el form
        $this->ApellidoP = $argumentos['apellidop'] ?? '';
        $this->ApellidoM = $argumentos['apellidom'] ?? '';
        $this->Telefono = $argumentos['telefono'] ?? '';
        $this->Direccion = $argumentos['direccion'] ?? '';
        $this->Genero = $argumentos['genero'] ?? '';
        $this->FechaNac = $argumentos['fechanac'] ?? '';
        $this->Edad = $argumentos['edad'] ?? '';
        $this->Por = $argumentos['por'] ?? ''; // para el historial y auditoria
    }

    // MÉTODOS *************************************************************************

    // Polimorfismo, modifica el metodo heredado

    // El arreglo vacio de errores ya se heredó desde la clase Principal, aqui se irá llenando
    // Metodo para validar que los campos del formulario se hayan llenado correctamente
    public function validar() : array{ // el metodo retorna un array
        // Validar campos (algunos no son necesarios porque son required)
        // if($this->Nombre === ''){
        //     self::$errores[] = "Ingresa un nombre";
        // }
        if(strlen($this->Nombre) < 3){
            self::$errores[] = "Ingresa un nombre(s) válido (3 caracteres min.)";
        }
        if(strlen($this->Nombre) >= 3 && !preg_match("/^[A-Za-záéíóúÁÉÍÓÚñÑ\s]+$/", $this->Nombre)){ // solo letras y espacios, acepta acentos y ñ
            self::$errores[] = "Ingresa un nombre(s) válido (sólo letras)";
        }
        // if($this->ApellidoP === ''){
        //     self::$errores[] = "Ingresa un apellido paterno";
        // }
        if(strlen($this->ApellidoP) < 3){
            self::$errores[] = "Ingresa un apellido paterno válido (3 caracteres min.)";
        }
        if(strlen($this->ApellidoP) >= 3 && !preg_match("/^[A-Za-záéíóúÁÉÍÓÚñÑ\s]+$/", $this->ApellidoP)){ // solo letras y espacios, acepta acentos y ñ
            self::$errores[] = "Ingresa un apellido paterno válido (sólo letras)";
        }
        // if($this->ApellidoM === ''){
        //     self::$errores[] = "Ingresa un apellido materno";
        // }
        if(strlen($this->ApellidoM) < 3){
            self::$errores[] = "Ingresa un apellido materno válido (3 caracteres min.)";
        }
        if(strlen($this->ApellidoM) >= 3 && !preg_match("/^[A-Za-záéíóúÁÉÍÓÚñÑ\s]+$/", $this->ApellidoM)){ // solo letras y espacios, acepta acentos y ñ
            self::$errores[] = "Ingresa un apellido materno válido (sólo letras)";
        }
        // if($this->Genero === ''){
        //     self::$errores[] = "Selecciona el género";
        // }
        // if($this->FechaNac === ''){
        //     self::$errores[] = "Selecciona la fecha de nacimiento";
        // }
        if(strlen($this->Direccion) < 40){ // si la direccion es menor a 40 caracteres
            self::$errores[] = "Ingresa una dirección válida (40 caracteres min.)";
        }
        // Expresion regular para telefonos
        if(!preg_match("/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/im", $this->Telefono)){
            self::$errores[] = "Ingresa un número telefónico válido";
        }
        // // Si no es exactamente 10 caracteres o si meten letras
        // if(strlen($this->Telefono) < 10 || strlen($this->Telefono) > 10 || !is_numeric($this->Telefono)){
        //     self::$errores[] = "Ingresa un teléfono válido";
        // }
        // Lo mismo pero con expresion regular
        // if(!preg_match('[0-9]{10}', $this->Telefono)){
        //     self::$errores[] = "Ingresa un teléfono válido";
        // }

        return self::$errores; // retorna el array
    }

    // Polimorfismo, esta clase hija tiene un metodo que no existe en el padre ni en la interfaz, es valido
    // Calcular la edad
    // Metodo que calcula la edad, toma la fecha introducida en crear y actualizar vendedor como parametro
    public function calculaedad(string $fechanacimiento) : void{
        list($año, $mes, $dia) = explode("-", $fechanacimiento);
        $añodiferencia = date("Y") - $año;
        $mesdiferencia = date("m") - $mes;
        $diadiferencia = date("d") - $dia;
        if($diadiferencia < 0 || $mesdiferencia < 0){
            $añodiferencia--;
        }

        if($añodiferencia >= 18){
            $this->Edad = $añodiferencia; // agrega la edad al objeto en memoria
        }else{
            self::$errores[] = "El vendedor no puede ser menor de 18 años";
        }
    }      
}
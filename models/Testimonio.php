<?php

// ESTE ARCHIVO ES UNA CLASE QUE HEREDA DE LA PRINCIPAL

namespace Model; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

class Testimonio extends ClasePrincipal implements ClasePrincipalInterfaz{
    // Array para sanitizar, dinamico de cada clase hija
    // Aqui tiene esta forma
    protected static $columnas = ['Id', 'Testimonio', 'Nombre', 'Creado', 'Por'];
    
    // Para los querys dinamicos en cada clase
    // Aqui es "testimonios"
    protected static $tabla = 'testimonios';

    // Crear las propiedades (atributos) de esta clase
    public $Id;
    public $Testimonio;
    public $Nombre;
    public $Creado;
    public $Por; // para el historial y auditoria

    // CONSTRUCTOR
    public function __construct(array $argumentos = []) // recibe de parametro el arreglo POST de cuando se envie el formulario, si no recibe nada (no está en la pagina de crear o actualizar) se inicializa el arreglo vacio para que los metodos estaticos de READ puedan usar la clase
    {
        // ?? por si no existe esa posicion, sea un string vacio o null
        $this->Id = $argumentos['id'] ?? null; // este siempre va a ser null porque no existe ese valor en el form, lo asigna la base de datos
        $this->Testimonio = $argumentos['testimonio'] ?? ''; // la posicion del array son los names de los inputs en el form
        $this->Nombre = $argumentos['nombre'] ?? '';
        $this->Creado = date('Y,m,d');
        $this->Por = $argumentos['por'] ?? ''; // para el historial y auditoria
    }

    // MÉTODOS *************************************************************************

    // Polimorfismo, modifica los metodos heredados

    // El arreglo vacio de errores ya se heredó desde la clase Principal, aqui se irá llenando
    // Metodo para validar que los campos del formulario se hayan llenado correctamente
    public function validar() : array{ // el metodo retorna un array
        // Validar campos (algunos no son necesarios porque son required)
        if(strlen($this->Nombre) < 8){ // si el nombre es menor a 8 caracteres
            self::$errores[] = "Ingresa un nombre completo válido (8 caracteres min.)";
        }
        if(strlen($this->Nombre) >= 8 && !preg_match("/^[A-Za-záéíóúÁÉÍÓÚñÑ\s]+$/", $this->Nombre)){ // solo letras y espacios, acepta acentos y ñ
            self::$errores[] = "Ingresa un nombre completo válido (sólo letras)";
        }
        if(strlen($this->Testimonio) < 40){ // si el testimonio es menor a 40 caracteres
            self::$errores[] = "Ingresa un testimonio válido (40 caracteres min.)";
        }

        return self::$errores; // retorna el array
    }
}
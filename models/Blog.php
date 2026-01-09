<?php

// ESTE ARCHIVO ES UNA CLASE QUE HEREDA DE LA PRINCIPAL

namespace Model; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

class Blog extends ClasePrincipal implements ClasePrincipalInterfaz{
    // Array para sanitizar, dinamico de cada clase hija
    // Aqui tiene esta forma
    protected static $columnas = ['Id', 'Titulo', 'Imagen', 'Descripcion', 'Contenido', 'Creado', 'Autor', 'Por'];
    
    // Para los querys dinamicos en cada clase
    // Aqui es "blog"
    protected static $tabla = 'blog';

    // Crear las propiedades (atributos) de esta clase
    public $Id;
    public $Titulo;
    public $Imagen;
    public $Descripcion;
    public $Contenido;
    public $Creado;
    public $Autor;
    public $Por; // para el historial y auditoria

    // CONSTRUCTOR
    public function __construct(array $argumentos = []) // recibe de parametro el arreglo POST de cuando se envie el formulario, si no recibe nada (no está en la pagina de crear o actualizar) se inicializa el arreglo vacio para que los metodos estaticos de READ puedan usar la clase
    {
        // ?? por si no existe esa posicion, sea un string vacio o null
        $this->Id = $argumentos['id'] ?? null; // este siempre va a ser null porque no existe ese valor en el form, lo asigna la base de datos
        $this->Titulo = $argumentos['titulo'] ?? ''; // la posicion del array son los names de los inputs en el form
        $this->Imagen = $argumentos['imagen'] ?? '';
        $this->Descripcion = $argumentos['descripcion'] ?? '';
        $this->Contenido = $argumentos['contenido'] ?? '';
        $this->Creado = date('Y,m,d');
        $this->Autor = $argumentos['autor'] ?? '';
        $this->Por = $argumentos['por'] ?? ''; // para el historial y auditoria
    }

    // MÉTODOS *************************************************************************

    // Polimorfismo, modifica los metodos heredados

    // El arreglo vacio de errores ya se heredó desde la clase Principal, aqui se irá llenando
    // Metodo para validar que los campos del formulario se hayan llenado correctamente
    public function validar() : array{ // el metodo retorna un array
        // Validar campos (algunos no son necesarios porque son required)
        // if($this->Titulo === ''){
        //     self::$errores[] = "Ingresa un título";
        // }
        if(strlen($this->Titulo) < 10){
            self::$errores[] = "Ingresa un título válido (10 caracteres min.)";
        }
        // if(!$this->Imagen){ // si no hay imagen
        //     self::$errores[] = "Agrega una imagen";
        // }
        if(strlen($this->Descripcion) < 60){ // si la descripcion es menor a 60 caracteres
            self::$errores[] = "Ingresa una descripción válida (60 caracteres min.)";
        }
        if(strlen($this->Descripcion) > 110){ // si la descripcion es menor a 110 caracteres
            self::$errores[] = "Ingresa una descripción válida (110 caracteres max.)";
        }
        // if($this->Autor === ''){
        //     self::$errores[] = "Ingresa el nombre del autor";
        // }
        if(strlen($this->Autor) < 3){ // si el autor es menor a 3 caracteres
            self::$errores[] = "Ingresa un autor válido (3 caracteres min.)";
        }
        if(strlen($this->Autor) >= 3 && !preg_match("/^[A-Za-z0-9áéíóúÁÉÍÓÚñÑ@\s]+$/", $this->Autor)){ // solo caracteres alfanuméricos y espacios, acepta acentos y ñ
            self::$errores[] = "Ingresa un autor válido (sólo letras y/o números)";
        }
        if(strlen($this->Contenido) < 50){ // si el contenido es menor a 50 caracteres
            self::$errores[] = "Ingresa un contenido válido (50 caracteres min.)";
        }

        return self::$errores; // retorna el array
    }
}
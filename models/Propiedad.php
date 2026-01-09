<?php

// ESTE ARCHIVO ES UNA CLASE QUE HEREDA DE LA PRINCIPAL

namespace Model; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

class Propiedad extends ClasePrincipal implements ClasePrincipalInterfaz{
    // Array para sanitizar, dinamico de cada clase hija
    // Aqui tiene esta forma
    protected static $columnas = ['Id', 'Titulo', 'Precio', 'Direccion', 'Imagen', 'Descripcion', 'DescripcionLarga', 'Habitaciones', 'Wc', 'Estacionamiento', 'Creado', 'VendedorId', 'Por'];
    
    // Para los querys dinamicos en cada clase
    // Aqui es "propiedades"
    protected static $tabla = 'propiedades';

    // Crear las propiedades (atributos) de esta clase
    public $Id;
    public $Titulo;
    public $Precio;
    public $Direccion;
    public $Imagen;
    public $Descripcion;
    public $DescripcionLarga;
    public $Habitaciones;
    public $Wc;
    public $Estacionamiento;
    public $Creado;
    public $VendedorId;
    public $Por; // para el historial y auditoria

    // CONSTRUCTOR
    public function __construct(array $argumentos = []) // recibe de parametro el arreglo POST de cuando se envie el formulario, si no recibe nada (no está en la pagina de crear o actualizar) se inicializa el arreglo vacio para que los metodos estaticos de READ puedan usar la clase
    {
        // ?? por si no existe esa posicion, sea un string vacio o null
        $this->Id = $argumentos['id'] ?? null; // este siempre va a ser null porque no existe ese valor en el form, lo asigna la base de datos
        $this->Titulo = $argumentos['titulo'] ?? ''; // la posicion del array son los names de los inputs en el form
        $this->Precio = $argumentos['precio'] ?? '';
        $this->Direccion = $argumentos['direccion'] ?? '';
        $this->Imagen = $argumentos['imagen'] ?? '';
        $this->Descripcion = $argumentos['descripcion'] ?? '';
        $this->DescripcionLarga = $argumentos['descripcionlarga'] ?? '';
        $this->Habitaciones = $argumentos['habitaciones'] ?? '';
        $this->Wc = $argumentos['wc'] ?? '';
        $this->Estacionamiento = $argumentos['estacionamiento'] ?? '';
        $this->Creado = date('Y,m,d');
        $this->VendedorId = $argumentos['vendedor'] ?? '';
        $this->Por = $argumentos['por'] ?? ''; // para el historial y auditoria
    }

    // MÉTODOS *************************************************************************

    // Polimorfismo, modifica el metodo heredado
    
    // El arreglo vacio de errores ya se heredó desde la clase Principal, aqui se irá llenando
    // Metodo para validar que los campos del formulario se hayan llenado correctamente
    // Se inicializa la variable cambio y nuevo en false, si se llama a la funcion desde actualizar o crear y alguna es true ejecuta la validacion del titulo
    public function validar(bool $cambio = false, bool $nuevo = false) : array{ // el metodo retorna un array
        // Validar campos (algunos no son necesarios porque son required)
        // if($this->Titulo === ''){
        //     self::$errores[] = "Ingresa un título";
        // }
        if(strlen($this->Titulo) < 10){
            self::$errores[] = "Ingresa un título válido (10 caracteres min.)";
        }
        // if($this->Precio === ''){
        //     self::$errores[] = "Ingresa un precio";
        // }
        if(strlen($this->Direccion) < 40){
            self::$errores[] = "Ingresa un dirección válida (40 caracteres min.)";
        }
        // if(!$this->Imagen){ // si no hay imagen
        //     self::$errores[] = "Agrega una imagen";
        // }
        if(strlen($this->Descripcion) < 50){ // si la descripcion es menor a 50 caracteres
            self::$errores[] = "Ingresa una descripción preview válida (50 caracteres min.)";
        }
        if(strlen($this->Descripcion) > 100){ // si la descripcion es mayor a 100 caracteres
            self::$errores[] = "Ingresa una descripción preview válida (100 caracteres max.)";
        }
        if(strlen($this->DescripcionLarga) < 50){ // si la descripcion es menor a 50 caracteres
            self::$errores[] = "Ingresa una descripción completa válida (50 caracteres min.)";
        }
        // if($this->Habitaciones === ''){
        //     self::$errores[] = "Ingresa el número de habitaciones";
        // }
        // if($this->Wc === ''){
        //     self::$errores[] = "Ingresa el número de baños";
        // }
        // if($this->Estacionamiento === ''){
        //     self::$errores[] = "Ingresa el número de estacionamientos";
        // }
        // if($this->VendedorId === ''){
        //     self::$errores[] = "Selecciona el vendedor";
        // }

        // Si el parametro se paso como true...
        if($nuevo){
            // Metodo estatico para consultar la BD y obtener todos las propiedades
            // (esta validacion se usa para la creacion de la carpeta de galeria de cada propiedad, ya que lleva el nombre de la propiedad y no se puede repetir el nombre)
            $propiedad = self::all();
            foreach($propiedad as $propiedadIndividual){
                if($this->Titulo === $propiedadIndividual->Titulo){ // compara el nombre introducido con los existentes
                    self::$errores[] = "Ya existe una propiedad con ese título, ingresa uno diferente";
                }
            }
        }

        // Si el parametro se paso como true...
        if($cambio){
            // Metodo estatico para consultar la BD y obtener todos las propiedades
            // (esta validacion se usa para la creacion de la carpeta de galeria de cada propiedad, ya que lleva el nombre de la propiedad y no se puede repetir el nombre)
            $propiedad = self::all();
            foreach($propiedad as $propiedadIndividual){
                if($this->Titulo === $propiedadIndividual->Titulo){ // compara el nombre introducido con los existentes
                    self::$errores[] = "Ya existe una propiedad con ese título, ingresa uno diferente";
                }
            }
        }

        return self::$errores; // retorna el array
    }
}
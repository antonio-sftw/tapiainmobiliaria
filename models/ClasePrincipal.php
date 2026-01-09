<?php

namespace Model; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface ClasePrincipalInterfaz {
    // GENERALES
    public static function conexion(object $database) : void;
    public function setImagen(string $imagen) : void;
    public function eliminarImagen() : void;
    public static function errores() : array;
    public function validar() : array;
    public function atributos() : array;
    public function sanitizar() : array;
    // CRUD
    public function crear() : bool; //CREATE
    public static function some(int $cantidad) : array; //READ
    public static function all() : array;
    public static function find(string $id) : ?object;
    public static function consultarSQL(string $query) : array;
    public function sincronizar(array $argumentos) : void; //UPDATE
    public function actualizar() : bool;
    public function eliminar() : bool; //DELETE
}

// ESTE ARCHIVO ES LA CLASE PRINCIPAL
// ABSTRACTA, NO SE PUEDE INSTANCIAR Y NO TIENE CONSTRUCTOR
// SIRVE DE PLANO PARA CREAR CLASES HIJAS SOLAMENTE, SER HEREDADA MAS NO USADA

abstract class ClasePrincipal implements ClasePrincipalInterfaz {
    // ATRIBUTOS GENERALES DE LA CLASE, SE HEREDAN A TODAS LAS CLASES HIJAS

    // Base de Datos
    // Static, no va a formar parte del constructor en la clase hija y no se va a reescribir nunca
    protected static $DB;

    // Array para sanitizar, dinamico de cada clase hija
    // Static, no va a formar parte del constructor en la clase hija
    protected static $columnas = [];

    // Para los querys dinamicos en cada clase
    // Static, no va a formar parte del constructor en la clase hija
    protected static $tabla = '';

    // Validacion
    // Arreglo con mensajes de error al no llenar bien el formulario
    // Static, no va a formar parte del constructor en la clase hija
    protected static $errores = [];

    // ESTA CLASE NO TIENE CONSTRUCTOR PORQUE NUNCA SERÁ INSTANCIADA

    // MÉTODOS *************************************************************************
    // Todo lo que diga static es dependiendo de en que clase hija se esté heredando el metodo, hace referencia a la instancia de esa clase, de esta no
    // Todo lo que diga self, hace referencia a la instancia de ésta clase
    // Todo lo que diga this hace referencia al objeto actual en memoria, la instancia en turno de esta clase o de las clases hijas que esta usando los metodos de la clase

    // Definir la conexion a la Base de Datos (Static)
    // El metodo no retorna nada
    public static function conexion(object $database) : void{ // su parametro es lo que retorna la funcion database.php
        // Almacena la conexion con la base de datos para usarla en los metodos CRUD de abajo
        self::$DB = $database; 
    }

    // Metodo para subida de archivos (imagenes)
    // El metodo no retorna nada
    public function setImagen(string $imagen) : void{ // su parametro es el nombre de la imagen que se subio en los form de propiedad y blog
        // Eliminar imagen previa (si existe y en la pagina actualizar)
        // Si hay un id, significa que se está actualizando, porque al momento de crear no existe el Id
        // this hace referencia al objeto en memoria actual, el que retorna find() con todos los datos de la consulta del registro por su id
        // vardump($this);
        if(isset($this->Id)){
            // Se manda a llamar al metodo eliminarImagen de abajo
            $this->eliminarImagen(); // mandar llamar un metodo dentro de otro metodo
        }

        // Y ya despues de eliminar, si es que se elimino algo, ahora entra la nueva imagen...

        // Si se subio una imagen (por primera vez o una nueva)...
        if($imagen){
            // Asignar o reasignar al atributo de Imagen, el nombre de la imagen
            $this->Imagen = $imagen;
        }
    }

    // Eliminar la imagen del registro
    // El metodo no retorna nada
    public function eliminarImagen() : void{
        // Comprobar si existe el archivo
        $existe = file_exists(CARPETA_IMAGENES_URL . $this->Imagen);
        // Si existe...
        if($existe){
            // funcion para eliminar un archivo, su parametro es la ruta y nombre del archivo a eliminar
            unlink(CARPETA_IMAGENES_URL . $this->Imagen);
        }
    }

    // Validacion (Static), metodo para mandar el arreglo vacio cuando es la primera vez que se entra y se inicialice en la pagina de crear, para que no marque error de undefined
    public static function errores() : array{ // el metodo retorna un array
        return static::$errores; // retorna el array
    }

    // Metodo para validar que los campos del formulario se hayan llenado correctamente
    public function validar() : array{ // el metodo retorna un array

        // La validacion es diferente en cada clase hija, este metodo se reescribe en ellas

        return static::$errores; // retorna el array
    }

    // Este metodo se encarga de iterar sobre array "columnas", mapear y crear un nuevo arreglo asoc con los datos que introducio el usuario video 354
    public function atributos() : array{ // el metodo retorna un array asoc
        $atributos = []; //iniciar el arreglo asoc
        // Iterar para sacar cada elemento del arreglo "columnas", static hace referencia al arreglo columnas dentro de cada clase hija, el de esta clase no
        foreach(static::$columnas as $columnaInd){
            if($columnaInd === 'Id') continue; // para ignorar la primer columna que es Id
            // Va creando el arreglo de llave y valor con el nombre de la columna y el valor que se introdujo
            // trim para quitar los espacios en blanco
            $atributos[$columnaInd] = trim($this->$columnaInd);
        }
        // vardump($atributos);
        return $atributos; // retorna el array asoc
    }

    // Sanitizar Datos y que no me manden mamadas y SQL injections
    // Recibe el arreglo asoc del metodo atributos()
    public function sanitizar() : array{ // el metodo retorna un array asoc
        // La variable almacena lo que la funcion retorna, un array asoc
        $atributos = $this->atributos(); // mandar llamar un metodo dentro de otro metodo

        $sanitizado = []; //iniciar el arreglo asoc
        // Iterar para sacar cada elemento de "atributos", con llave y valor
        foreach($atributos as $key => $value){
            // Se accede al metodo "escape_string" de la instancia DB que recibe el value como parametro y lo sanitiza, va creando el arreglo de llave y valor con el valor sanitizado
            $sanitizado[$key] = self::$DB->escape_string($value);
        }
        // vardump($sanitizado);
        return $sanitizado; // retorna el array asoc
    }

// ////////////////////////////////////////////////  CRUD  /////////////////////////////////////////////////////////

    // (CREATE) ++++++++++++++++++++++++++++++++++++++++++++++++++

    // Guardar en la Base de Datos
    public function crear() : bool{ // el metodo retorna un bool
        // Sanitizar lo que el usuario haya ingresado
        // Recibe el arreglo asoc del metodo sanitizar
        $atributos = $this->sanitizar(); // mandar llamar un metodo dentro de otro metodo
        // vardump($atributos);

        // Funciones para escribir el query mas facil
        // array_keys = regresa solo las llaves de un arreglo asoc en forma de arreglo normal
        // array_values = regresa solo los valores de un arreglo asoc en forma de arreglo normal
        // join = transforma un arreglo en texto plano
        $stringcolumns = join(', ', array_keys($atributos));
        $stringvalues = join("', '", array_values($atributos));
        // vardump($stringcolumns);
        // vardump($stringvalues);

        // Insertar en la BD
        // static::tabla es el valor que tiene esa variable dependiendo de en que clase se esté heredando
        $query = "INSERT INTO " . static::$tabla . " ( " . $stringcolumns . " ) VALUES ('". $stringvalues . "')";
        // vardump($query);
        // Se accede al metodo "query" de la instancia DB que recibe la consulta como parametro, guarda en la BD
        // $resultado = self::$DB->query($query);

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

    // (READ) ++++++++++++++++++++++++++++++++++++++++++++++++++++

    // Listar solo determinada cantidad de registros (index frontend o pagina de anuncios)
    // Su parametro es la cantidad de registros que se quieren
    // Lor registros se listan de forma descendente
    // (Static) y usa los metodos consultarSQL y crearObjeto
    public static function some(int $cantidad) : array{ // el metodo retorna un array
        // static::tabla es el valor que tiene esa variable dependiendo de en que clase se esté heredando
        $query = "SELECT * FROM " . static::$tabla . " ORDER BY Id DESC LIMIT $cantidad";
        // Se llama al metodo estatico consultarSQL que recibe la consulta como parametro
        // Y la variable almacena lo que la funcion retorna (arreglo de objetos)
        $resultado = static::consultarSQL($query); // mandar llamar un metodo dentro de otro metodo
        
        return $resultado; // retorna el array
    }
    // Listar todos los registros
    // Lor registros se listan de forma descendente
    // (Static) y usa los metodos consultarSQL y crearObjeto
    public static function all() : array{ // el metodo retorna un array
        // static::tabla es el valor que tiene esa variable dependiendo de en que clase se esté heredando
        $query = "SELECT * FROM " . static::$tabla . " ORDER BY Id DESC";
        // Se llama al metodo estatico consultarSQL que recibe la consulta como parametro
        // Y la variable almacena lo que la funcion retorna (arreglo de objetos)
        $resultado = static::consultarSQL($query); // mandar llamar un metodo dentro de otro metodo
        
        return $resultado; // retorna el array
    }
    // Busca un registro por su ID
    // (Static) y usa los metodos consultarSQL y crearObjeto
    // Su parametro es el id que saca de la url por medio de $_GET y se almacena en la variable "id"
    public static function find(string $id) : ?object{ // el metodo retorna un objeto, el ? indica que el retorno es opcional (en caso de que no exista el registro)
        // Consultar la BD para obtener el registro con el id solicitado 
        // static::tabla es el valor que tiene esa variable dependiendo de en que clase se esté heredando
        $query = "SELECT * FROM " . static::$tabla . " WHERE Id = $id";
        // Se llama al metodo estatico consultarSQL que recibe la consulta como parametro
        // Y la variable almacena lo que la funcion retorna (arreglo de objeto)
        $resultado = static::consultarSQL($query); // mandar llamar un metodo dentro de otro metodo
        
        // funcion para sacar el primer elemento de un arreglo, que es lo que nos interesa aqui, tener unicamente el objeto
        return array_shift($resultado); // retorna el objeto
    }
    // Recibe el query del metodo de some, all o find
    // (Static)
    public static function consultarSQL(string $query) : array{ // el metodo retorna un array
        // CONSULTAR LA BASE DE DATOS
        // Se accede al metodo "query" de la instancia DB que recibe la consulta como parametro
        // $resultado = self::$DB->query($query);
        
        // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
        $stmt = self::$DB->prepare($query);
        $stmt->execute();
        $resultado = $stmt->get_result();

        // ITERAR LOS RESULTADOS
        $array = []; //iniciar el arreglo
        // Mientras haya registros en la tabla consultada...
        // transforma el resultado de la consulta en arreglos asoc
        while($registro = $resultado->fetch_assoc()){
            // Se llama al metodo protected estatico crearObjeto que recibe cada registro de una tabla como parametro
            // En "array" se almacena lo que la funcion retorna (objetos)
            // vardump($registro);
            $array[] = static::crearObjeto($registro); // mandar llamar un metodo dentro de otro metodo
        }
        // vardump($array); // resultado: un arreglo de objetos

        // LIBERAR LA MEMORIA
        // Se accede al metodo "free" de la instancia DB que libera la conexion, ayuda al performance
        $resultado->free();
        // Se cierra la conexion
        $stmt->close();

        // RETORNAR LOS RESULTADOS
        return $array; // retorna el arreglo de objetos
    }
    // (Static)
    // Recibe cada arreglo asoc del metodo consultarSQL
    // Convierte los arreglos asoc a objetos
    // Se puede agregar nuevos metodos que no se definieron en la interfaz
    // No está en la interfaz porque el metodo de acceso es protected y la interfaz solo admite public
    protected static function crearObjeto(array $registro) : object{ // el metodo retorna el registro como objeto (instancia de la clase en la que herede y se mande llamar este metodo) 
        // vardump($registro);

        // Creando nuevos objetos (instancias) de la clase actual (Propiedad/Vendedor/Blog/Usuario)
        // static es dependiendo de en que clase hija se esté heredando, se crea de acuerdo a las propiedades y el constructor definido en esa clase
        $objeto = new static;
        // vardump($objeto);

        // Iterar para sacar cada elemento de "registro", con llave y valor
        foreach($registro as $key => $value){
            // Funcion para comparar si cada atributo del objeto se llama igual que cada llave del arreglo asoc
            // Ej: Id atributo = Id key, Titulo atributo = Titulo key
            if(property_exists($objeto, $key)){
                // mapear, espejo, objetos exactamente iguales al arreglo asoc
                $objeto->$key = $value;
            }
        }
        // vardump($objeto);
        return $objeto; // retorna el objeto (instancia) de la clase
    }

    // (UPDATE) ++++++++++++++++++++++++++++++++++++++++++++++++++

    // Sincroniza el objeto en memoria que retorna find() en la pagina actualizar con los cambios realizados por el usuario
    // Toma como parametro un arreglo asoc, que va a ser el arreglo "argumentos" de la pagina actualizar 
    // El metodo no retorna nada
    public function sincronizar(array $argumentos) : void{
        // vardump($argumentos);
        // vardump($this); //this hace referencia al objeto en memoria actual, el que retorna find() con todos los datos de la consulta del registro por su id

        // Iterar para sacar cada elemento de "argumentos", con llave y valor para irlos asignando / reescribiendo en el objeto en memoria 
        foreach($argumentos as  $key => $value){
            // Funcion para comparar si cada atributo del objeto se llama igual que cada llave del arreglo asoc
            // Ej: Id atributo = Id key, Titulo atributo = Titulo key
            // AND que el valor no sea null (es null si es la imagen que se controla por otro arreglo, o es el ID o la fecha Creado que no deben de cambiar)
            if(property_exists($this, $key) && !is_null($value)){
                // mapear, reescribir, objeto en memoria exactamente igual al arreglo asoc "argumentos"
                $this->$key = $value;
            }

        }
        // vardump($this);
    }
    // Guardar los cambios en la Base de Datos
    public function actualizar() : bool{ // el metodo retorna un bool
        // Sanitizar lo que el usuario haya ingresado
        // Recibe el arreglo asoc del metodo sanitizar
        $atributos = $this->sanitizar(); // mandar llamar un metodo dentro de otro metodo
        // vardump($atributos);

        // Actualizar en la BD
        // FORMA RARA DE HACER EL QUERY *****************************************************
        $valores = [];
        foreach($atributos as $key => $value){
            $valores [] = "{$key} = '{$value}'";
        }
        // vardump($valores);

        // join = transforma un arreglo en texto plano
        $string = join(', ', $valores);
        // vardump($string);

        // static::tabla es el valor que tiene esa variable dependiendo de en que clase se esté heredando
        $query = "UPDATE " . static::$tabla . " SET " . $string . " WHERE Id = " . static::$DB->escape_string($this->Id) . "";
        // this hace referencia al objeto en memoria actual, el que retorna find() con todos los datos de la consulta del registro por su id y se sanitiza el Id
        // vardump($query);
        // **********************************************************************************

        // Actualizar en la BD
        // // static::tabla es el valor que tiene esa variable dependiendo de en que clase se esté heredando esta
        // $query = "UPDATE " . static::$tabla . " SET Titulo = '$atributos[Titulo]', Precio = '$atributos[Precio]', Direccion = '$atributos[Direccion]', Imagen = '$atributos[Imagen]', Descripcion = '$atributos[Descripcion]', DescripcionLarga = '$atributos[DescripcionLarga]', Habitaciones = '$atributos[Habitaciones]', Wc = '$atributos[Wc]', Estacionamiento = '$atributos[Estacionamiento]', VendedorId = '$atributos[VendedorId]' WHERE Id = " . self::$DB->escape_string($this->Id) . "";
        // // this hace referencia al objeto en memoria actual, el que retorna find() con todos los datos de la consulta del registro por su id y se sanitiza el Id
        // vardump($query);

        // Se accede al metodo "query" de la instancia DB que recibe la consulta como parametro, guarda en la BD
        // $resultado = self::$DB->query($query);

        // SENTENCIAS PREPARADAS (son mas pasos, pero asi no me hakian ni sql injections ni meten mamadas en la url)
        $stmt = self::$DB->prepare($query);
        $stmt->execute();
        // vardump($stmt);
        // Si ese valor es 0 o 1 es que se hizo correctamente, 0 es ningun cambio
        if($stmt->affected_rows >= 0){
            $resultado = true;
        }else{
            $resultado = false;
        }
        $stmt->close();
        
        return $resultado; // retorna el bool
    }

    // (DELETE) ++++++++++++++++++++++++++++++++++++++++++++++++++

    // Eliminar un registro
    public function eliminar() : bool{ // el metodo retorna un bool
        // Eliminar registro
        // this hace referencia al objeto en memoria actual, el que retorna find() con todos los datos de la consulta del registro por su id y se sanitiza el Id
        // static::tabla es el valor que tiene esa variable dependiendo de en que clase se esté heredando 
        $query = "DELETE FROM " . static::$tabla . " WHERE Id = " . self::$DB->escape_string($this->Id) . "";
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
        
        if($resultado){ // si se borro el registro...
            // Se manda a llamar al metodo eliminarImagen 
            $this->eliminarImagen(); // mandar llamar un metodo dentro de otro metodo
        }

        return $resultado; // retorna el bool
    }
}
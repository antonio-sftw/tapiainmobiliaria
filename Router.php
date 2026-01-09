<?php

namespace MVC; // subnombres subnombres para que 2 clases se puedan llamar igual y no choquen, se definen en el composer.json

// INTERFACE
// Una interface es el plano de una clase
// Nos dice que hace una clase, que funciones tiene y que datos retorna

interface RouterInterfaz {
    public function get(string $url, array $funcion) : void;
    public function post(string $url, array $funcion) : void;
    public function comprobarRutas() : void;
    public function view(string $vistaEspecifica, array $datos) : void;
}

// ESTE ARCHIVO ES UNA CLASE

class Router implements RouterInterfaz{
    // ATRIBUTOS GENERALES DE LA CLASE

    // Arreglos para almacenar las rutas de cada tipo de metodo
    public $rutasGET = [];
    public $rutasPOST = [];

    // ESTA CLASE NO TIENE CONSTRUCTOR
    
    // MÉTODOS *************************************************************************

    // Metodo para todas las URL que van a reaccionar a un GET
    // Sus parametros son la url actual o que se este visitando y la funcion asociada a esa url, se pasan en public/index.php
    // Convierte el arreglo rutasGet en asoc
    // Este metodo no retorna nada
    public function get(string $url, array $funcion) : void{ 
        // this hace referencia al objeto en memoria actual
        // Como llave-valor, le asigna a tal url su funcion
        // vardump($this);
        $this->rutasGET[$url] = $funcion;
    }

    // Metodo para todas las URL que van a reaccionar a un POST
    // Sus parametros son la url actual o que se este visitando y la funcion asociada a esa url, se pasan en public/index.php
    // Convierte el arreglo rutasPost en asoc
    // Este metodo no retorna nada
    public function post(string $url, array $funcion) : void{ 
        // this hace referencia al objeto en memoria actual
        // Como llave-valor, le asigna a tal url su funcion
        // vardump($this);
        $this->rutasPOST[$url] = $funcion;
    }

    // Metodo para comprobar que una ruta exista y que soporte GET o POST
    // Este metodo no retorna nada
    public function comprobarRutas() : void{
        // vardump($_SERVER); // contiene toda la informacion relacionada al servidor y navegador

        // Conocer lo que el usuario escribio en la url o en que pagina esta
        $urlActual = $_SERVER['PATH_INFO'] ?? '/'; // ?? si no existe esa llave del arreglo SERVER (el usuario esta en la raiz del proyecto), la url actual es una /
        // ['SCRIPT_URL'] en host
        // vardump($urlActual);

        // Saber si el metodo de la pagina es POST o GET
        $metodo = $_SERVER['REQUEST_METHOD']; 

        if($metodo === 'GET'){
            // vardump($this->rutasGET);

            // Leer la funcion que está asociada a la url actual
            // si la url no esta registrada en public/index.php (no existe en el proyecto), la varible es null
            // La variable guarda el controlador y el metodo asociado
            $funcion = $this->rutasGET[$urlActual] ?? null;
            // vardump($funcion);
        }else{
            // vardump($this->rutasPOST);

            // Leer la funcion que está asociada a la url actual
            // si la url no esta registrada en public/index.php (no existe en el proyecto), la varible es null
            // La variable guarda el controlador y el metodo asociado
            $funcion = $this->rutasPOST[$urlActual] ?? null;
            // vardump($funcion);
        }

        // Si la url existe y hay una funcion asociada a ella...
        if($funcion){
            // Funcion para llamar una funcion cuando no se sabe como se llama (porque depende de la url en la que se encuentre el usuario), sus parametros son la funcion asociada y this para pasarle todas las rutas en el objeto/instancia Router
            // vardump($this);
            call_user_func($funcion, $this);
        }else{
            // Si no existe...
            
            // Se accede al metodo "view" del objeto router, muestra la vista
            // Su parametro es el nombre de la vista que se quiere mostrar y los datos en forma de array asoc
            $this->view('error', [ // mandar llamar un metodo dentro de otro metodo
                'error' => '404'
            ]);
        }
    }

    // Metodo para mostrar una vista
    // Su parametro es es el nombre de la vista que se quiere mostrar y los datos en forma de arreglo asoc
    // El metodo no retorna nada
    public function view(string $vistaEspecifica, array $datos) : void{
        // Iterar para sacar cada elemento de "datos", con llave y valor
        // vardump($datos);
        foreach($datos as $key => $value){
            // $$ = variable de variable, mantiene el nombre y no pierde el valor (video 395)
            // Genera variables con el nombre de los keys del arreglo asoc que se le pasa
            $$key = $value;
            // vardump($key);
        }

        // Funcion que comienza el output buffering (almacenamiento en memoria), almacena en memoria "tal" vista
        ob_start();

        // Llama al archivo HTML de la vista que se necesita
        require 'views/' . $vistaEspecifica . '.php';

        // Funcion que almacena la vista en la variable "contenido" y despues limpia la memoria
        $contenido = ob_get_clean(); // $contenido es la misma variable de views/layout.php
        // vardump($contenido);

        // Llama al archivo "layout.php", la PAGINA MAESTRA, para que use la variable $contenido con los datos de la vista especifica
        require 'views/layout.php';
    }
}
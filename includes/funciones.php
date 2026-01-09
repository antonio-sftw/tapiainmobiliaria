<?php

// RUTAS
// constantes
define('TEMPLATES_URL', __DIR__ . '\templates');
// define('FUNCIONES_URL', __DIR__ . 'funciones.php');
define('CARPETA_IMAGENES_URL', $_SERVER["DOCUMENT_ROOT"] . '/imagenes/');
define('CARPETA_GALERIAPROP_URL', $_SERVER["DOCUMENT_ROOT"] . '/galeriaProp/');
// define('CARPETA_IMAGENES_URL', $_SERVER["DOCUMENT_ROOT"] . '/tapiainmobiliaria/public/imagenes/'); // en hosting
// define('CARPETA_IMAGENES_URL', $_SERVER["DOCUMENT_ROOT"] . '/tapiainmobiliaria/public/imagenes/'); // en hosting
// vardump($_SERVER["DOCUMENT_ROOT"]);

// FUNCIONES

// Funcion que revisa si un usuario está autenticado para entrar a funciones de administrador
function autenticado() : array{ //La funcion retorna un array asoc
    // Funcion para arrancar una sesion
    session_start();
    // Inicializar arreglo
    $autenticar = [];
    // Si está autenticado (el arreglo SESSION no esta vacio)...
    if(!empty($_SESSION)){
        // variable que es igual a las propiedades del arreglo asoc $_SESSION en login.php
        $autenticar = [
            'login' => $_SESSION['login'],
            'nombreusuario' => $_SESSION['user'],
            'horadeacceso' => $_SESSION["ultimoAcceso"]
        ];
        return $autenticar; // retorna el arreglo asoc
    }
    return $autenticar; // retorna el arreglo vacio
}

// Funcion que revisa si un usuario está autenticado para actualizar a un usuario
function autenticadoParaActualizar() : array{ //La funcion retorna un array asoc
    // La sesion ya no se inicia, porque ya se inicio en la funcion de arriba
    // Inicializar arreglo
    $autenticar = [];
    // Si está autenticado...
    if($_SESSION['actualizar'] === true){
        // variable que es igual a las propiedades del arreglo asoc $_SESSION en verificacion-actualizar.php
        $autenticar = [
            'actualizar' => $_SESSION['actualizar'],
        ];
        return $autenticar; // retorna el arreglo asoc con el nuevo atributo
    }
    return $autenticar; // retorna el arreglo vacio sin el privilegio de actualizar
}

// Funcion para Escapar / Sanitizar el html en los inputs
// Recibe de parametro lo que el usuario haya escrito en cada input y que se almacenó en el objeto / instancia propiedad/vendedor/usuario/blog
function sanit(string $html) : string{ // La funcion retorna un string
    // funcion que inutiliza codigo malicioso
    $sanit = htmlspecialchars($html);
    return $sanit; // retorna el string
}

// Funcion para validar los input hidden de eliminar, que solo se ejecuten si el value es alguno de estos
// Recibe de parametro el value que hay en el input hidden
function validarValue(string $value) : bool{ // La funcion retorna un bool
    $permitidos = ['propiedad', 'vendedor', 'usuario', 'blog', 'historial', 'testimonio'];

    // Funcion que revisa si un elemento esta dentro de un arreglo, devuelve true o false
    return in_array($value, $permitidos); // retorna el bool
}

// Funcion que valida si el id de la url es un id valido de la BD al actualizar una propiedad/usuario/vendedor/entrada
// Recibe de parametro el id de la url
function validarID(string $id){
    $url = explode('/', $_SERVER['PATH_INFO']);

    // Comprobar que sea un id real y no mamadas
    $valido = filter_var($id, FILTER_VALIDATE_INT);
    // Si no es valido
    if(!$valido){
        // Operador ternario para saber a donde mandar al usuario si falla la validacion del ID
        header(($url[1] === 'admin') ? 'Location: /admin' : 'Location: /');
    }
}    

// Funcion para dar formato d/m/Y a las fechas que devuelve la BD
// Recibe de parametro la fecha del objeto
function formatoFecha(string $fecha) : string{ // La funcion retorna un string
    $fechaOriginal = strtotime($fecha);
    $nuevaFecha = date("d/m/Y", $fechaOriginal);
    return $nuevaFecha; // retorna el string
}

// Funcion para eliminar la carpeta de galeria de una propiedad cuando esta se elimina, recibe de parametro la direccion del directorio
function eliminarGaleria(string $carpeta) : bool{
    // Busca todos los archivos en un directorio
    foreach(glob($carpeta . "/*") as $archivosCarpeta){
        // Si es otro directorio, ejecuta la funcion sobre si misma para entrar en el 
        if(is_dir($archivosCarpeta)){
            eliminarGaleria($archivosCarpeta);
        }else{
            // Si no es un directorio, lo borra
            unlink($archivosCarpeta);
        }
    }
    // Ya con los directorios vacios se borra el directorio, la funcion retorna un bool si se borraron correctamente
    return rmdir($carpeta); // retorna el bool
}

// Funcion para debuggear
function vardump($variable){
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}
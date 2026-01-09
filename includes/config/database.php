<?php
// CONECTAR A UNA BASE DE DATOS CON POO

function conectar() : ?mysqli{ // la funcion retorna una instancia de tipo mysqli ?(opcional)
    // Crear un objeto (instancia) de la clase mysqli
    $db = new mysqli('localhost', 'root', '', 'tapiainmobiliaria');
    
    // Comprobar si se conectó correctamente
    if(!$db){ // Si db está vacio...
        echo "Error en la conexion con la base de datos";
        exit; //... se detiene la ejecucion
    }

    return $db; // retorna la instancia
}
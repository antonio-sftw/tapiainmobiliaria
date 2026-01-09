<?php

// ESTE ES EL ARCHIVO PRINCIPAL DE PHP, MANDA A LLAMAR OTROS ARCHIVOS, FUNCIONES Y CLASES

// ARCHIVOS
require 'funciones.php';
require 'config/database.php';
// Se importa el archivo autoload
require __DIR__ . '/../vendor/autoload.php'; // autoload de composer

// Establecer zona horaria para funciones de date y time
date_default_timezone_set('America/Mexico_City');

// Crear la conexion a la BD
$db = conectar(); // la variable almacena lo que la funcion retorna

// CLASES
// Namespaces definidos en los archivos de /models
use Model\ClasePrincipal;
// Acceder al metodo estatico "conexion" dentro de la clase principal para mandarle la conexion y se use en la clase principal y las que heredan
// Se puede usar un metodo estatico de una clase abstracta porque no se está instanciando
ClasePrincipal::conexion($db); // Las variables y metodos static no requieren ser instanciados para utilizarse
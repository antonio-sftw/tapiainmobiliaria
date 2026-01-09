        <?php
        // La funcion esta cargada en el archivo "app"
        $autenticar = autenticado(); // la variable almacena lo que la funcion retorna

        // AUTENTICACION DE ADMINISTRADOR
        // Si no está autenticado... (el arreglo se retorno vacio de la funcion)
        if(empty($autenticar)){ 
            header('Location: /');
        }
        
        // Cerrar sesion despues de determinado tiempo
        $fechaGuardada = $autenticar['horadeacceso']; 
        $ahora = date("Y-m-d H:i:s");
        $tiempo_transcurrido = (strtotime($ahora) - strtotime($fechaGuardada)); 
        
        if($tiempo_transcurrido >= 900){
            header('Location: /logout');
        }else{
            $autenticar['horadeacceso'] = $ahora;
        }
        ?>
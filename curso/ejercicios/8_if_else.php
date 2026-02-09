<?php
    //if else
        //si no es verdadero hacemos esto 
    


    //verificar si un numero es positivo o negativo 
    $numero = -3;
    if($numero >= 0) {
        echo "Tenemos un numero numero positivo o es sero y es: $numero";

    }else{
        echo "El numero $numero es negativo";
    }

    echo ('<br>');

    //Verificar si un usuario esta logeado
    $usuarioLogeado = false;
    if($usuarioLogeado ) {
        echo "BIENVENIDO!!";

    }else{
        echo "Por favor inicia sesion";
    }

    


?>
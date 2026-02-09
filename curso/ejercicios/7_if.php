<?php
    /**
     * ¿QUE ES UNA ESTRUCTURA DE CONTROL?
     * es una estructura que nos ayuda con el flujo de ejecucion de nuestro codigo
     */



    //if ---> es una estructura condicional donde si la condicion se cumple se ejecuta 
    /* su estructura o declaracion es 
                 if(condicion){
                 
                 
                 }
     */



    if(true){
        echo ("Esta estructura se ejecuto bien!");
    }
    echo ("<br>");

    //verificar que un numero sea mayor a 10

    $numero = 15;

    if($numero > 10){
        //interpolacion
        echo "El numero $numero es mayor a 10!";

    }
     echo ("<br>");

     //verifica si una variable esta definida y no esta vacia 

     $texto = "Hola";
     if(isset($texto) && !empty($texto)){
        echo "Texto valido: $texto";
    }
    echo ("<br>");

    //Verificar si una persona tiene acceso
    $estaRegistrado = true;
    if($estaRegistrado){
        echo "acceso concedido al sistema";
    }




?>
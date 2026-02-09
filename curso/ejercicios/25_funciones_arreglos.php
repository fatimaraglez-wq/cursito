<?php

    $numeeros = [1,2,3,4,5];
    //contar el elemento de un arreglo 
    echo"<h4>Contar elementos de un arreglo</h4>";
    echo count($numeeros);
    echo "<hr>";
    //agregar al final dee un arreglo 
    array_push($numeeros,6);
    echo "<pre>";
    var_dump($numeeros);
    echo "<pre>";
    echo "<hr>";

    //agregar al inicio de arreglo
    array_unshift($numeeros,100);
    echo "<pre>";
    var_dump($numeeros);
    echo "<pre>";
    echo "<hr>";

    //eliminar al final de un arreglo
    $elimino = array_pop($numeeros);
    echo $elimino;
    echo "<pre>";
    var_dump($numeeros);
    echo "<pre>";
    echo "<hr>";

    //eliminar al inicio 
    $elInicio = array_shift($numeeros);
    echo $elInicio;
    echo "<pre>";
    var_dump($numeeros);
    echo "<pre>";



    //Verificar si existe una clave 
    $personas = [
        "nombre" => "Fati",
        "curso" => "php 8"
    ];
    if (in_array("Fati", $personas)) {
        echo "El nombre esta en el arreglo";
    }else{
        echo "No lo encontre";
    }
    echo "<hr>";
    
    
    #FUNCIONES DE ORDEENAMIENTO 
    //Orden ascendente 

    sort($numeeros);
    print_r($numeeros);
    echo "<hr>";

    //Orden desendente 
    rsort($numeeros);
    print_r($numeeros);
    echo "<hr>";

    //Combinar arreglos
    $a = [1,2,3];
    $b = [4,5,6];
    $c = array_merge($a, $b);
    print_r($c);
    echo "<hr>";

    //Buscar en un arreglo 
    $posicion = array_search(6,$b);
    echo $b [$posicion];



?>